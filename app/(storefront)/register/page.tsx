import { redirect } from "next/navigation";
import { getCurrentUser } from "@/lib/auth";
import { AuthFormClient } from "@/components/AuthFormClient";

export const dynamic = "force-dynamic";

export default async function RegisterPage() {
  const user = await getCurrentUser();
  if (user) redirect("/account");
  return <AuthFormClient mode="register" />;
}
