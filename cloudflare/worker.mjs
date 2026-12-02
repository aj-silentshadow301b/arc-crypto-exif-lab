const allowed = new Set(['/', '/index.php', '/health.php', ...['caesar_rot','vigenere','xor','hash','b64xor','exif','recon'].map(n=>`/challenges/${n}.php`), ...['style.css','mark.svg','team_photo.jpg','hash.txt','wordlist.txt','xor_cipher.txt'].map(n=>`/assets/${n}`)]);
export default {
  async fetch(request, env) {
    const url = new URL(request.url);
    if (!allowed.has(url.pathname)) return new Response('Not found', {status:404});
    if (!['GET','HEAD','POST'].includes(request.method)) return new Response('Method not allowed', {status:405,headers:{Allow:'GET, HEAD, POST'}});
    if (Number(request.headers.get('content-length') || 0) > 16384) return new Response('Request too large', {status:413});
    const origin = new URL(env.LAB_ORIGIN);
    const target = new URL(origin);
    target.pathname = url.pathname;
    target.search = url.search;
    const headers = new Headers(request.headers);
    headers.delete('host');
    headers.set('X-Forwarded-Proto','https');
    try {
      const upstream = await fetch(target, {method:request.method,headers,body:request.body,redirect:'manual',signal:AbortSignal.timeout(90000)});
      const response = new Response(upstream.body, upstream);
      response.headers.set('Cache-Control','no-store');
      response.headers.set('X-Content-Type-Options','nosniff');
      response.headers.set('X-Frame-Options','DENY');
      const location = response.headers.get('location');
      if (location) {
        const redirect = new URL(location, target);
        if (redirect.origin === origin.origin) response.headers.set('location',url.origin+redirect.pathname+redirect.search);
      }
      return response;
    } catch {
      return new Response('<!doctype html><html lang="en"><meta name="viewport" content="width=device-width"><title>CryptArc is waking up</title><h1>The lab is waking up</h1><p>Please wait a minute, then reload. Your Render service may be starting.</p><a href="/">Reload the lab</a></html>',{status:503,headers:{'Content-Type':'text/html; charset=utf-8','Retry-After':'30','Cache-Control':'no-store'}});
    }
  }
};
