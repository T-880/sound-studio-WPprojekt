<footer class="footer">

    <div class="container footer-grid">

        <!-- LOGOTYP OCH BESKRIVNING -->
        <div>

            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <span>◈</span> SOUND STUDIO
            </a>

            <p>
                Recording, production, mixing and mastering.
                Bringing creative ideas to life through professional sound.
            </p>

        </div>


        <!-- EXPLORE -->
        <div>

            <h4>EXPLORE</h4>

            <a href="<?php echo esc_url(home_url('/#home')); ?>">Home</a>
            <a href="<?php echo esc_url(home_url('/#about')); ?>">About us</a>
            <a href="<?php echo esc_url(home_url('/#services')); ?>">Services</a>
            <a href="<?php echo esc_url(home_url('/#studio')); ?>">The studio</a>

        </div>


        <!-- CONTACT -->
        <div>

            <h4>CONTACT</h4>

            <a href="<?php echo esc_url(home_url('/#contact')); ?>">Get in touch</a>
            <a href="<?php echo esc_url(home_url('/#contact')); ?>">Book a session</a>
            <a href="mailto:info@soundstudio.se">Email us</a>

        </div>


        <!-- SOCIAL MEDIA -->
        <div>

            <h4>FOLLOW US</h4>

            <a href="#" target="_blank" rel="noopener noreferrer">Instagram ↗</a>
            <a href="#" target="_blank" rel="noopener noreferrer">Facebook ↗</a>
            <a href="#" target="_blank" rel="noopener noreferrer">YouTube ↗</a>

        </div>

    </div>


    <!-- FOOTER BOTTOM -->
    <div class="container footer-bottom">

        <p>
            © <?php echo esc_html(wp_date('Y')); ?>
            SOUND STUDIO. ALL RIGHTS RESERVED.
        </p>

        <p>
            RECORDING · PRODUCTION · MIXING · MASTERING
        </p>

    </div>

</footer>


<?php wp_footer(); ?>

</body>
</html>