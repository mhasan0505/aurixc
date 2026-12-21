import { NextRequest, NextResponse } from "next/server";
import { createSession, hashPassword } from "@/lib/auth";
import { getDB } from "@/lib/db";

export async function POST(req: NextRequest): Promise<Response> {
  const body = (await req.json().catch(() => ({}))) as {
    name?: string;
    email?: string;
    password?: string;
    password_confirmation?: string;
    phone?: string;
    address?: string;
    city?: string;
  };

  const name = body.name?.trim();
  const email = body.email?.trim().toLowerCase();
  const password = body.password || "";

  if (!name || !email || password.length < 8) {
    return NextResponse.json(
      { error: "Name, valid email, and a password of at least 8 characters are required." },
      { status: 422 }
    );
  }
  if (body.password_confirmation !== undefined && body.password_confirmation !== password) {
    return NextResponse.json({ error: "Passwords do not match." }, { status: 422 });
  }

  const db = getDB();
  const existing = await db.prepare("SELECT id FROM users WHERE LOWER(email) = ?").bind(email).first();
  if (existing) {
    return NextResponse.json({ error: "An account with this email already exists." }, { status: 422 });
  }

  const passwordHash = await hashPassword(password);
  const res = await db
    .prepare(
      `INSERT INTO users (name, email, role, phone, address, city, password_hash)
       VALUES (?, ?, 'customer', ?, ?, ?, ?)`
    )
    .bind(
      name,
      email,
      body.phone?.trim() || null,
      body.address?.trim() || null,
      body.city?.trim() || null,
      passwordHash
    )
    .run();

  const userId = Number(res.meta.last_row_id);
  await createSession(userId);
  return NextResponse.json({ message: "Account created successfully.", redirect_url: "/account" });
}
