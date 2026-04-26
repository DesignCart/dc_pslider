<p><strong>dc_pslider</strong> is a lightweight slider module for PrestaShop designed to balance performance, simplicity, and practical usability in real-world e-commerce projects.</p>
<p>The module allows administrators to create and manage slides directly from the back office, including support for separate images for desktop, tablet, and mobile devices. It uses modern HTML techniques such as <code>&lt;picture&gt;</code> and <code>srcset</code> to deliver optimized images depending on screen size.</p>
<p>Slides can include images, alt text, and optional links, making it suitable for both marketing campaigns and navigation purposes on the homepage. The module is rendered on the <code>displayHome</code> hook and integrates seamlessly with standard PrestaShop layouts.</p>
<h3>Key Features</h3>
<ul>
<li>Multiple slides with drag &amp; drop sorting</li>
<li>Separate images for desktop, tablet, and mobile</li>
<li>Automatic fallback between image sizes</li>
<li>Alt text and clickable links per slide</li>
<li>Built-in file manager (no external dependency)</li>
<li>Configurable navigation colors (normal and hover states)</li>
<li>Adjustable autoplay speed</li>
<li>Lightweight frontend based on Owl Carousel</li>
<li>Minimal JavaScript and optimized rendering</li>
</ul>
<h3>Architecture</h3>
<p>The module follows a clean and predictable structure:</p>
<ul>
<li>Core logic handled in the main module class</li>
<li>Slide data stored as JSON in configuration</li>
<li>Admin panel powered by dynamic JavaScript UI</li>
<li>Custom file manager with secure upload and listing API</li>
<li>Frontend rendering via Smarty templates</li>
<li>Conditional asset loading to avoid duplication</li>
</ul>
<h3>Performance &amp; Design Philosophy</h3>
<p>The module is intentionally minimal. Instead of offering dozens of rarely used features, it focuses on:</p>
<ul>
<li>fast loading times</li>
<li>simple configuration</li>
<li>predictable behavior</li>
<li>low maintenance overhead</li>
</ul>
<p>Images can be optimized using modern formats like WEBP and lazy loading, helping reduce bandwidth usage on mobile devices.</p>
<h3>Security</h3>
<p>The built-in file manager includes:</p>
<ul>
<li>back office authentication checks</li>
<li>token validation</li>
<li>file type and size restrictions</li>
<li>protection against path traversal</li>
<li>controlled upload directory</li>
</ul>
<p>This ensures that file operations remain secure and limited to authorized users.</p>
<h3>Typical Use Case</h3>
<ul>
<li>homepage campaign banners</li>
<li>seasonal promotions</li>
<li>category navigation highlights</li>
<li>product or brand showcases</li>
</ul>
<p>The workflow is straightforward: upload images, set links, reorder slides, and publish &mdash; no code required.</p>
<h3>Resources</h3>
<ul>
<li>Project page: 👉&nbsp;<a href="https://www.designcart.pl/laboratorium/319-lekki-slider-dla-prestashop-z-mozliwoscia-dostosowania-wygladu.html">Lightweight PrestaShop slider with customizable design</a></li>
<li>Author: 👉&nbsp;<a href="https://www.designcart.pl/pawel-nosko.html">Paweł Nosko</a></li>
</ul>
<h3>Summary</h3>
<p><strong>dc_pslider</strong> is a practical, production-ready slider module for PrestaShop that delivers essential functionality without unnecessary complexity. It is especially useful for teams that need a reliable, easy-to-manage solution for homepage content.</p>
