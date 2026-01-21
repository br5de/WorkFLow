<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            
            <div class="footer-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo">
                    <?php 
                    // Usamos el mismo logo que en el header si existe
                    $custom_logo_id = get_theme_mod('custom_logo');
                    $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
                    
                    if (has_custom_logo()) {
                        echo '<img src="' . esc_url($logo[0]) . '" alt="' . get_bloginfo('name') . '" style="max-height: 40px; width: auto;">';
                    } else {
                        // Fallback si no hay logo subido
                        echo '<span class="logo-icon">W</span>';
                        echo '<span class="logo-text">WorkFlow</span>';
                    }
                    ?>
                </a>
                <p class="footer-tagline">
                    Helping developers and remote workers optimize their workspace with honest recommendations.
                </p>
            </div>

            <div class="footer-links">
                <div class="footer-column">
                    <h3 class="footer-title">Categories</h3>
                    <ul class="footer-menu">
                        <li><a href="<?php echo home_url('/hardware'); ?>">Hardware</a></li>
                        
                        <li><a href="<?php echo home_url('/software-ai'); ?>">Software & AI</a></li>
                        
                        <li><a href="<?php echo home_url('/guides'); ?>">Guides</a></li>
                        
                        <li><a href="<?php echo home_url('/comparisons'); ?>">Comparisons</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3 class="footer-title">Company</h3>
                    <ul class="footer-menu">
                        <li><a href="<?php echo home_url('/about'); ?>">About</a></li>
                        <li><a href="<?php echo home_url('/affiliate-disclosure'); ?>">Affiliate Disclosure</a></li>
                        <li><a href="<?php echo home_url('/privacy-policy'); ?>">Privacy Policy</a></li>
                        <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3 class="footer-title">Stay Updated</h3>
                    <p class="footer-newsletter-text">
                        Get the latest guides and recommendations delivered to your inbox.
                    </p>
                    <form class="footer-newsletter-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="newsletter_signup">
                        <?php wp_nonce_field('newsletter_signup_action', 'newsletter_nonce'); ?>
                        <input 
                            type="email" 
                            name="email" 
                            placeholder="Your email" 
                            class="footer-newsletter-input"
                            required
                        >
                        <button type="submit" class="footer-newsletter-btn">Join</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="copyright">
                © <?php echo date('Y'); ?> WorkFlow. All rights reserved.
            </p>
            <p class="affiliate-notice">
                Affiliate Disclosure: Some links on this site are affiliate links. We may earn a commission if you make a purchase through these links, at no extra cost to you.
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

<style>
/* Footer Styles */
.site-footer {
    background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-navy) 100%);
    color: white;
    padding: 60px 0 30px;
    margin-top: 80px;
}

.footer-top {
    display: grid;
    grid-template-columns: 1.5fr 2fr;
    gap: 60px;
    padding-bottom: 40px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 30px;
}

/* Footer Brand */
.footer-brand {
    max-width: 400px;
}

.footer-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    font-weight: 700;
    font-size: 20px;
    color: white;
    text-decoration: none;
}

/* Estilo para el texto si falla la imagen */
.footer-logo .logo-icon {
    width: 40px;
    height: 40px;
    background: var(--color-primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 20px;
}

.footer-tagline {
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.6;
    font-size: 15px;
}

/* Footer Links */
.footer-links {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
}

.footer-column {
    display: flex;
    flex-direction: column;
}

.footer-title {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 20px;
    color: white;
}

.footer-menu {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.footer-menu a {
    color: rgba(255, 255, 255, 0.7);
    font-size: 15px;
    transition: color 0.3s ease;
    text-decoration: none;
}

.footer-menu a:hover {
    color: var(--color-primary);
}

/* Footer Newsletter */
.footer-newsletter-text {
    color: rgba(255, 255, 255, 0.7);
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 16px;
}

.footer-newsletter-form {
    display: flex;
    gap: 8px;
}

.footer-newsletter-input {
    flex: 1;
    padding: 10px 16px;
    border-radius: 6px;
    border: 2px solid rgba(255, 255, 255, 0.2);
    background-color: rgba(255, 255, 255, 0.1);
    color: white;
    font-size: 14px;
    transition: var(--transition);
}

.footer-newsletter-input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.footer-newsletter-input:focus {
    outline: none;
    border-color: var(--color-primary);
    background-color: rgba(255, 255, 255, 0.15);
}

.footer-newsletter-btn {
    padding: 10px 24px;
    background-color: var(--color-primary);
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: var(--transition);
}

.footer-newsletter-btn:hover {
    background-color: var(--color-primary-dark);
    transform: translateY(-2px);
}

/* Footer Bottom */
.footer-bottom {
    text-align: center;
    padding-top: 30px;
}

.copyright {
    color: rgba(255, 255, 255, 0.6);
    font-size: 14px;
    margin-bottom: 8px;
}

.affiliate-notice {
    color: rgba(255, 255, 255, 0.5);
    font-size: 12px;
    max-width: 800px;
    margin: 0 auto;
    line-height: 1.5;
}

/* Responsive */
@media (max-width: 968px) {
    .footer-top {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .footer-links {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .site-footer {
        padding: 40px 0 20px;
        margin-top: 60px;
    }

    .footer-links {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .footer-newsletter-form {
        flex-direction: column;
    }

    .footer-newsletter-btn {
        width: 100%;
    }
}
</style>

</body>
</html>