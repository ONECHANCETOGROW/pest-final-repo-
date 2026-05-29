const express = require('express');
const fs = require('fs');
const path = require('path');
const app = express();

const PUBLIC_DIR = path.join(__dirname, 'public_html');

// Serve static assets correctly
app.use('/assets', express.static(path.join(PUBLIC_DIR, 'assets')));
app.use('/images', express.static(path.join(PUBLIC_DIR, 'images')));

app.use((req, res) => {
  console.log(`[REQUEST] ${req.method} ${req.url}`);
  let urlPath = req.path;
  
  // Default to index.php
  if (urlPath === '/' || urlPath === '') {
    urlPath = '/index.php';
  } else if (!urlPath.endsWith('.php') && !urlPath.includes('.')) {
    // If requesting a clean route, try appending .php
    urlPath += '.php';
  }
  
  const filePath = path.join(PUBLIC_DIR, urlPath);
  
  // If the file doesn't exist, return 404
  if (!fs.existsSync(filePath) || fs.statSync(filePath).isDirectory()) {
    return res.status(404).send('<h1>404 Page Not Found</h1><p>The requested page could not be located on the server.</p>');
  }
  
  let content = fs.readFileSync(filePath, 'utf8');
  let pageTitle = "Parker Pest Pro";
  
  // 1. Extract $page_title variable if present
  const titleMatch = content.match(/\$page_title\s*=\s*['"](.+?)['"];/);
  if (titleMatch) {
    pageTitle = titleMatch[1];
  }
  
  // 2. Parse include 'includes/header.php';
  content = content.replace(/<\?php[\s\S]*?include\s+['"]includes\/header\.php['"];\s*\?>/g, () => {
    const headerPath = path.join(PUBLIC_DIR, 'includes', 'header.php');
    if (fs.existsSync(headerPath)) {
      return fs.readFileSync(headerPath, 'utf8');
    }
    return '<!-- header.php missing -->';
  });
  
  // 3. Parse include 'includes/footer.php';
  content = content.replace(/<\?php\s*include\s+['"]includes\/footer\.php['"];\s*\?>/g, () => {
    const footerPath = path.join(PUBLIC_DIR, 'includes', 'footer.php');
    if (fs.existsSync(footerPath)) {
      return fs.readFileSync(footerPath, 'utf8');
    }
    return '<!-- footer.php missing -->';
  });
  
  // 4. Resolve PHP echoes
  content = content.replace(/<\?php\s+echo\s+isset\(\$page_title\)\s*\?\s*\$page_title\s*:\s*['"](.+?)['"]\s*;\s*\?>/g, (match, defTitle) => {
    return pageTitle || defTitle;
  });
  
  content = content.replace(/<\?php\s+echo\s+date\(['"]Y['"]\);\s*\?>/g, () => {
    return new Date().getFullYear().toString();
  });
  
  // 5. Strip any remaining PHP blocks to clean up HTML output
  content = content.replace(/<\?php[\s\S]*?\?>/g, '');
  
  res.send(content);
});

const PORT = process.env.PORT || 3000;
app.listen(PORT, () => {
  console.log(`==================================================`);
  console.log(`🚀 Parker Pest Pro Preview Server is running!`);
  console.log(`👉 http://localhost:${PORT}`);
  console.log(`==================================================`);
});
