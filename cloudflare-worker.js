
// Cloudflare Worker script for WordPress integration with Canva
addEventListener('fetch', event => {
  event.respondWith(handleRequest(event.request))
})

async function handleRequest(request) {
  const url = new URL(request.url)
  
  // Handle Canva API proxy requests
  if (url.pathname.startsWith('/canva-api/')) {
    return handleCanvaAPIRequest(request)
  }
  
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

// Handle Canva API proxy requests
async function handleCanvaAPIRequest(request) {
  const url = new URL(request.url)
  const canvaPath = url.pathname.replace('/canva-api', '')
  const canvaURL = `https://api.canva.com/v1${canvaPath}`
  
  // Get API key from headers (should be set by WordPress)
  const apiKey = request.headers.get('X-Canva-API-Key')
  if (!apiKey) {
    return new Response(JSON.stringify({ error: 'API key required' }), {
      status: 401,
      headers: {
        'Content-Type': 'application/json',
        'Access-Control-Allow-Origin': '*',
        'Access-Control-Allow-Methods': 'GET, POST, PUT, DELETE, OPTIONS',
        'Access-Control-Allow-Headers': 'Content-Type, Authorization, X-Canva-API-Key'
      }
    })
  }
  
  // Handle CORS preflight
  if (request.method === 'OPTIONS') {
    return new Response(null, {
      headers: {
        'Access-Control-Allow-Origin': '*',
        'Access-Control-Allow-Methods': 'GET, POST, PUT, DELETE, OPTIONS',
        'Access-Control-Allow-Headers': 'Content-Type, Authorization, X-Canva-API-Key'
      }
    })
  }
  
  // Create new request to Canva API
  const canvaRequest = new Request(canvaURL, {
    method: request.method,
    headers: {
      'Authorization': `Bearer ${apiKey}`,
      'Content-Type': 'application/json',
      'User-Agent': 'OneSecond-Cloudflare-Worker/1.0'
    },
    body: request.method !== 'GET' ? request.body : null
  })
  
  try {
    const response = await fetch(canvaRequest)
    const responseBody = await response.text()
    
    return new Response(responseBody, {
      status: response.status,
      headers: {
        'Content-Type': 'application/json',
        'Access-Control-Allow-Origin': '*',
        'Access-Control-Allow-Methods': 'GET, POST, PUT, DELETE, OPTIONS',
        'Access-Control-Allow-Headers': 'Content-Type, Authorization, X-Canva-API-Key'
      }
    })
  } catch (error) {
    return new Response(JSON.stringify({ error: 'Canva API request failed' }), {
      status: 500,
      headers: {
        'Content-Type': 'application/json',
        'Access-Control-Allow-Origin': '*'
      }
    })
  }
}

// Rate limiting function (basic example)
async function isRateLimited(key, limit = 10, window = 60) {
  // In production, use Cloudflare KV or Durable Objects
  // This is a simplified example
  return false
}
