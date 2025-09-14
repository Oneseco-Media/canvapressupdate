
// Cloudflare Worker script for WordPress integration
addEventListener('fetch', event => {
  event.respondWith(handleRequest(event.request))
})

async function handleRequest(request) {
  const url = new URL(request.url)
  
  // Security headers
  const securityHeaders = {
    'X-Frame-Options': 'SAMEORIGIN',
    'X-Content-Type-Options': 'nosniff',
    'X-XSS-Protection': '1; mode=block',
    'Referrer-Policy': 'strict-origin-when-cross-origin',
    'Permissions-Policy': 'camera=(), microphone=(), geolocation=()',
    'Strict-Transport-Security': 'max-age=31536000; includeSubDomains; preload'
  }
  
  // Handle WordPress admin and wp-login protection
  if (url.pathname.includes('/wp-admin') || url.pathname.includes('/wp-login.php')) {
    // Add rate limiting for admin pages
    const clientIP = request.headers.get('CF-Connecting-IP')
    const rateLimitKey = `wp-admin-${clientIP}`
    
    // Check rate limit (simplified - in production use KV storage)
    // This is a basic example
  }
  
  // Handle static assets with long cache
  if (url.pathname.match(/\.(css|js|png|jpg|jpeg|gif|svg|woff|woff2|ttf|eot)$/)) {
    const response = await fetch(request)
    const newResponse = new Response(response.body, {
      status: response.status,
      statusText: response.statusText,
      headers: {
        ...response.headers,
        'Cache-Control': 'public, max-age=31536000, immutable',
        ...securityHeaders
      }
    })
    return newResponse
  }
  
  // Handle Canva integration requests
  if (url.pathname.includes('canva_access=1') || url.pathname.includes('canva_webhook')) {
    // Allow iframe embedding for Canva integration
    const canvaSecurityHeaders = {
      ...securityHeaders,
      'X-Frame-Options': 'ALLOWALL',
      'Content-Security-Policy': 'frame-ancestors *; default-src \'self\' \'unsafe-inline\' \'unsafe-eval\' https: data:;'
    }
    
    const response = await fetch(request)
    
    const newResponse = new Response(response.body, {
      status: response.status,
      statusText: response.statusText,
      headers: {
        ...response.headers,
        ...canvaSecurityHeaders,
        'Access-Control-Allow-Origin': '*',
        'Access-Control-Allow-Methods': 'GET, POST, OPTIONS',
        'Access-Control-Allow-Headers': 'Content-Type, Authorization'
      }
    })
    
    return newResponse
  }
  
  // Handle WordPress requests
  const response = await fetch(request)
  
  // Add security headers to all responses
  const newResponse = new Response(response.body, {
    status: response.status,
    statusText: response.statusText,
    headers: {
      ...response.headers,
      ...securityHeaders
    }
  })
  
  return newResponse
}

// Rate limiting function (basic example)
async function isRateLimited(key, limit = 10, window = 60) {
  // In production, use Cloudflare KV or Durable Objects
  // This is a simplified example
  return false
}
