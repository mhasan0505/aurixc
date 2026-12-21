import { NextResponse } from "next/server";
import { destroySession } from "@/lib/auth";

export async function POST(): Promise<Response> {
  await destroySession();
  return NextResponse.json({ message: "Signed out.", redirect_url: "/admin/login" });
}
