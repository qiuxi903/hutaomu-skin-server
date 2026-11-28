<?php

namespace App\Http\Middleware;

/* 安全响应头: 全局中间件(Kernel $middleware), 所有响应(含 API/Yggdrasil 端点)统一携带。
   X-Frame-Options DENY 禁止被 iframe 嵌套(点劫持); nosniff 防止 MIME 嗅探把
   用户上传内容当脚本执行; Referrer-Policy 限制外链引荐泄露站内路径。
   生产 nginx 侧可再加 HSTS(依赖 HTTPS, 本地 php -S 下开启会坏 cookie, 故不在此处) */
class SecHeaders
{
    public function handle($request, \Closure $next)
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $response;
    }
}
