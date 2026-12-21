import { NextRequest, NextResponse } from "next/server";
import { createSession, hashPassword, verifyPassword } from "@/lib/auth";
import { getDB } from "@/lib/db";

export async function POST(req: NextRequest): Promise<Response> {
  const body = (await req.json().catch(() => ({}))) as { email?: string; password?: string };
  const email = body.email?.trim().toLowerCase();
  const password = body.password || "";

  if (!email || !password) {
    return NextResponse.json({ error: "Email and password are required." }, { status: 422 });
  }

  const db = getDB();
  const user = await db
    .prepare("SELECT id, email, role, password_hash FROM users WHERE LOWER(email) = ?")
    .bind(email)
    .first<{ id: number; email: string; role: string; password_hash: string }>();

  if (!user || !(await verifyPassword(password, user.password_hash))) {
    return NextResponse.json({ error: "Invalid email or password." }, { status: 401 });
  }

  // Upgrade legacy plain seed password to PBKDF2 on first login
  if (user.password_hash.startsWith("plain:")) {
    const upgraded = await hashPassword(password);
    await db.prepare("UPDATE users SET password_hash = ? WHERE id = ?").bind(upgraded, user.id).run();
  }

  await createSession(user.id);
  return NextResponse.json({ message: "Signed in successfully.", redirect_url: "/account" });
}
