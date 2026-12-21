import handler from "vinext/server/app-router-entry";

export default {
  async fetch(request: Request, env: Env, ctx: ExecutionContext): Promise<Response> {
    return handler.fetch(request, env as Parameters<typeof handler.fetch>[1], ctx);
  },
};
