<?php
/**
 * Home Section: Why Choose Us + Quote Form
 * @package Logistiq
 */
?>
<section class="section why-choose-section" id="whyChooseSection">
    <div class="container">
        <div class="why-choose__grid">
            <div class="why-choose__content" data-animate="fade-right">
                <div class="section-tag">
                    <span class="section-tag__icon"></span>
                    <span class="section-tag__text"><?php esc_html_e( 'Why Choose us', 'logistiq' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( 'Efficient, Safe, & Swift Logistics Solution!', 'logistiq' ); ?></h2>
                <ul class="why-choose__list">
                    <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg><?php esc_html_e( 'Make long term business decisions', 'logistiq' ); ?></li>
                    <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg><?php esc_html_e( 'Transparent career journey and support.', 'logistiq' ); ?></li>
                    <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg><?php esc_html_e( 'Be a responsible member of the community', 'logistiq' ); ?></li>
                    <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg><?php esc_html_e( 'Provide a service we are proud of', 'logistiq' ); ?></li>
                </ul>
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'Contact Us', 'logistiq' ); ?></a>
            </div>
            <div class="why-choose__form-wrapper" data-animate="fade-left">
                <div class="quote-form">
                    <h3 class="quote-form__title"><?php esc_html_e( 'Request a Quote', 'logistiq' ); ?></h3>
                    <form class="quote-form__form" id="quoteForm">
                        <input type="hidden" name="action" value="logistiq_quote">
                        <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'logistiq_nonce' ) ); ?>">
                        <div class="form-row">
                            <input type="text" name="name" placeholder="<?php esc_attr_e( 'Your Name', 'logistiq' ); ?>" required>
                            <input type="email" name="email" placeholder="<?php esc_attr_e( 'Email Address', 'logistiq' ); ?>" required>
                        </div>
                        <div class="form-row">
                            <input type="tel" name="phone" placeholder="<?php esc_attr_e( 'Phone Number', 'logistiq' ); ?>">
                            <select name="service">
                                <option value=""><?php esc_html_e( 'Select Service', 'logistiq' ); ?></option>
                                <option value="international"><?php esc_html_e( 'International Shipping', 'logistiq' ); ?></option>
                                <option value="ocean"><?php esc_html_e( 'Ocean Freight', 'logistiq' ); ?></option>
                                <option value="rail"><?php esc_html_e( 'Rail Freight', 'logistiq' ); ?></option>
                                <option value="road"><?php esc_html_e( 'Road Transport', 'logistiq' ); ?></option>
                            </select>
                        </div>
                        <div class="form-row">
                            <label class="form-range-label"><?php esc_html_e( 'Distance (Kilo):', 'logistiq' ); ?> <span id="distanceValue">500</span> km</label>
                            <input type="range" name="distance" min="10" max="5000" value="500" class="form-range" id="distanceRange">
                        </div>
                        <textarea name="message" rows="3" placeholder="<?php esc_attr_e( 'Your Message', 'logistiq' ); ?>"></textarea>
                        <button type="submit" class="btn btn--primary btn--full"><?php esc_html_e( 'Submit Request', 'logistiq' ); ?></button>
                    </form>
                    <div class="quote-form__result" id="quoteResult" aria-live="polite"></div>
                </div>
            </div>
        </div>
    </div>
</section>
