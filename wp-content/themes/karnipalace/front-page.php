<?php get_header(); ?>

<section class="hero" id="home">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>

  <div class="hero-content reveal">
    <span class="hero-subtitle">
      Royal Rajasthani Hospitality
    </span>

    <h1>
      Shree Karni<br>
      <span class="italic gold-text">Palace</span>
    </h1>

    <p style="margin-bottom:40px;">
      Experience the timeless grandeur of a true heritage landmark.
    </p>

    <a href="#rooms" class="btn-luxury">
      Discover The Palace
    </a>
  </div>
</section>



<section class="section-padding amenities" id="dining">
  <div class="container">

    <div class="amenities-wrapper reveal">
      <div class="amenities-list">

        <div class="amenity-item">
          <div>
            <h3>Elite Rooms</h3>
            <span>Comfortable Rooms With Elegance</span>
          </div>
          <i class="fa-solid fa-bed"></i>
        </div>

        <div class="amenity-item">
          <div>
            <h3>Rooftop Restaurant</h3>
            <span>Scenic Dining With Panoramic Views</span>
          </div>
          <i class="fas fa-utensils"></i>
        </div>

        <div class="amenity-item">
          <div>
            <h3>The Bar</h3>
            <span>Fine Spirits & Vintage Wines</span>
          </div>
          <i class="fas fa-glass-cheers"></i>
        </div>

        <div class="amenity-item">
          <div>
            <h3>Banquet Hall</h3>
            <span>Royal Lawns & Banquets</span>
          </div>
          <i class="fas fa-concierge-bell"></i>
        </div>

        <div class="amenity-item">
          <div>
            <h3>Wedding Garden</h3>
            <span>Perfect Venue For Weddings</span>
          </div>
          <i class="fas fa-archway"></i>
        </div>

      </div>

      <div class="amenity-img-holder"></div>
    </div>

    <!-- Stats -->
    <div class="stats-section reveal">
      <div class="stats-grid">

        <div class="stat-item">
          <span>51</span>
          <p>Elite Rooms</p>
        </div>

        <div class="stat-item">
          <span>2</span>
          <p>Banquet Hall</p>
        </div>

        <div class="stat-item">
          <span>1</span>
          <p>Wedding Garden</p>
        </div>

      </div>
    </div>

  </div>
</section>



<section class="section-padding room-section" id="rooms">
  <div class="container">

    <div class="room-header reveal">
      <h5>ACCOMMODATION</h5>
      <h2>Live Like <span class="italic">Royalty</span></h2>
      <p style="color:#666;">
        Every room at Shree Karni Palace tells a story of elegance, history, and comfort.
      </p>
    </div>

    <div class="room-content-wrapper reveal">

      <!-- Navigation -->
      <div class="room-nav">
        <a class="r-link active" onclick="changeRoom('single', this)">King Room</a>
        <a class="r-link" onclick="changeRoom('couple', this)">Deluxe Room</a>
        <a class="r-link" onclick="changeRoom('family', this)">Twin Room</a>
        <a class="r-link" onclick="changeRoom('vip', this)">Super Deluxe Room</a>
      </div>

      <!-- Display -->
      <div class="room-display" id="room-display">

        <div class="room-visual">
          <img
            id="room-img"
            src="<?php echo get_template_directory_uri(); ?>/assets/img/king-size-room.jpeg"
            alt="Room">
        </div>

        <div class="room-info">
          <h3 id="room-title">King Room</h3>

          <p id="room-desc">
            A classic room featuring traditional Rajasthani architecture,
            jharokha windows, and modern amenities for a comfortable stay.
          </p>

          <div class="room-specs">
            <div class="spec">
              <i class="fas fa-bed"></i>
              <span id="room-bed">1 King Bed</span>
            </div>
            <div class="spec">
              <i class="fas fa-ruler-combined"></i>
              <span id="room-size">350 SQ FT</span>
            </div>
          </div>

          <div class="room-amenities-grid" id="room-facilities">
            <div class="ra-item"><i class="fas fa-circle"></i> High-speed Wifi</div>
            <div class="ra-item"><i class="fas fa-circle"></i> 24/7 Room Service</div>
            <div class="ra-item"><i class="fas fa-circle"></i> Minibar</div>
            <div class="ra-item"><i class="fas fa-circle"></i> Heritage Decor</div>
          </div>

          <br><br>

          <a href="#book" class="btn-luxury"
             style="border-color: var(--charcoal); color: var(--charcoal);">
            Book This Room
          </a>
        </div>

      </div>
    </div>

  </div>
</section>
<section class="events-section" id="events">
  <div class="events-box reveal">
    <h2>A Royal Wedding Destination</h2>

    <p>
      Celebrate your special day with the grandeur of Shree Karni Palace.
      From intimate ceremonies to lavish receptions.
    </p>

    <a href="#book" class="btn-luxury"
       style="color:white; border-color:white;">
      Plan Your Wedding
    </a>
  </div>
</section>





<section class="section-padding booking-section" id="book">
  <div class="container">
    <div class="booking-container reveal">

      <div class="booking-text">
        <h2>Book Your <br><span class="gold-text">Stay</span></h2>
        <p style="color:#888; margin-top:20px;">
          Secure your reservation at the best rates directly with us.
        </p>
      </div>

      <form method="post">

        <?php wp_nonce_field('booking_form_nonce', 'booking_nonce'); ?>

        <div class="booking-fields">

          <div class="input-group">
            <label>Check In</label>
            <input type="date" name="check_in" required>
          </div>

          <div class="input-group">
            <label>Check Out</label>
            <input type="date" name="check_out" required>
          </div>

          <div class="input-group">
            <label>Guests</label>
            <select class="selects" name="guests" required>
              <option value="2 Guests">2 Guests</option>
              <option value="Family (3-4)">Family (3-4)</option>
              <option value="Group (5+)">Group (5+)</option>
            </select>
          </div>

          <div class="input-group">
            <label>Room Type</label>
            <select class="selects" name="room_type" required>
              <option value="Heritage Room">Heritage Room</option>
              <option value="Royal Suite">Royal Suite</option>
              <option value="The SKP Villa">The SKP Villa</option>
            </select>
          </div>

          <div class="input-group">
            <label>Name</label>
            <input type="text" name="customer_name" placeholder="Your Name" required>
          </div>

          <div class="input-group">
            <label>Phone</label>
            <input type="text" name="phone" placeholder="Contact Number" required>
          </div>

        </div>

        <br><br>
        <button type="submit" name="submit_booking" class="btn-luxury" style="width:100%">
          Confirm Booking
        </button>

      </form>

    </div>
  </div>
</section>


<?php get_footer(); ?>
