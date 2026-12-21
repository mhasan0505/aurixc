import { NextRequest, NextResponse } from "next/server";

export async function POST(req: NextRequest): Promise<Response> {
  const body = (await req.json().catch(() => ({}))) as {
    name?: string;
    email?: string;
    subject?: string;
    message?: string;
  };

  if (!body.name?.trim() || !body.email?.trim() || !body.subject?.trim() || !body.message?.trim()) {
    return NextResponse.json({ error: "All fields are required." }, { status: 422 });
  }

  return NextResponse.json({
    message: "Thank you for reaching out! Our concierge team will respond shortly.",
  });
}
