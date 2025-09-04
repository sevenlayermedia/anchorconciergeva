/* https://github.com/peledies/google-places */
(function($) {
  $.googlePlaces = function(element, options) {

    var defaults = {
      placeId: '', 
      render: ['reviews'], 
      min_rating: '', 
      max_rows: '5', 
      rotateTime: true,
      showReviewDate: '',
      schema: {
        displayElement: '#schema',
        // type: 'Store',
        beforeText: '',
        middleText: '',
        afterText: 'reviews',
        image: null,
        priceRange: null
      }
    };

    var plugin = this;

    plugin.settings = {}

    var $element = $(element),
      element = element;
    plugin.init = function() {
      plugin.settings = $.extend({}, defaults, options);
      $element.html("<div id='the-reviews'></div>"); // create a plug for google to load data into
      initialize_place(function(place){
        plugin.place_data = place;
        // render specified sections
        if(plugin.settings.render.indexOf('reviews') > -1){
          renderReviews(plugin.place_data.reviews);
          if(!!plugin.settings.rotateTime) {
            initRotation();
          }
        }
        // render schema markup
        addSchemaMarkup(
          capture_element(plugin.settings.schema.displayElement),
          plugin.place_data
        );
      });
    }
    var capture_element = function(element) {
      if(element instanceof jQuery) {
        return element;
      } else if (typeof element == 'string') {
        try {
          var ele = $(element);
          if( ele.length ) {
          return ele;
          } else {
          throw 'Element [' + element + '] couldnt be found in the DOM. Skipping '+element+' markup generation.';
          }
        } catch(e) {
          console.warn(e);
        }
      }
    }
    var initialize_place = function(c){
    var map = new google.maps.Map(document.getElementById('the-reviews'));

    var request = {
      placeId: plugin.settings.placeId
    };

    var service = new google.maps.places.PlacesService(map);

    service.getDetails(request, function(place, status) {
      if (status == google.maps.places.PlacesServiceStatus.OK) {
        c(place);
      }
    });
    }
   var sort_by_date = function(ray) {
      ray.sort(function(a, b){
        var keyA = new Date(a.time * 1000);
        var keyB = new Date(b.time * 1000);
        if (keyA < keyB) return -1;
        if (keyA > keyB) return 1;
        return 0;
      });
      return ray;
    };
    var filter_minimum_rating = function(reviews){
      for (var i = reviews.length -1; i >= 0; i--) {
        if(reviews[i].rating < plugin.settings.min_rating){
          reviews.splice(i,1);
        }
      }
      return reviews;
    }
    var renderReviews = function(reviews) {
      reviews = sort_by_date(reviews);
      reviews = filter_minimum_rating(reviews);
      var html = "";
      var row_count = (plugin.settings.max_rows > 0)? plugin.settings.max_rows - 1 : reviews.length - 1;
      // make sure the row_count is not greater than available records
      row_count = (row_count > reviews.length-1)? reviews.length -1 : row_count;
      html = html+"<div class='py-3 carousel owl-carousel owl-carousel-testimonials-list owl-theme'>"
      for (var i = row_count; i >= 0; i--) {
        var stars = renderStars(reviews[i].rating);
        var date = convertTime(reviews[i].time);
        var review_date = plugin.settings.showReviewDate === true
        ? "<span class='review-date' itemprop='datePublished'>" + date + "</span> "
        : "<span class='review-date' itemprop='datePublished'></span> ";
        html = html+"<div class='review-item col-12 grid-item' itemprop='review' itemscope itemtype='http://schema.org/Review'><div class='card h-400px p-4 overflow-auto'><div class='review-meta align-items-center'><img src='"+reviews[i].profile_photo_url+"'/><div><span class='review-author d-block font-weight-bold' itemprop='author'>"+reviews[i].author_name+"</span><span class='review-sep'></span>"+review_date+"</span></div><i class='icon-google-mark ml-auto'></i></div>"+stars+"<div class='review-inner'><meta itemprop='itemReviewed' content='http://schema.org/<?php echo $business_type; ?>' /><p class='review-text' itemprop='description'>"+reviews[i].text+"</p></div></div></div>"
      };
      html = html+"</div>"
      $element.append(html);
    }
    var initRotation = function() {
      var $reviewEls = $element.children('.review-item');
      var currentIdx = $reviewEls.length > 0 ? 0 : false;
      $reviewEls.hide();
      if(currentIdx !== false) {
        $($reviewEls[currentIdx]).show();
        setInterval(function(){ 
          if(++currentIdx >= $reviewEls.length) {
            currentIdx = 0;
          }
          $reviewEls.hide();
          $($reviewEls[currentIdx]).fadeIn('slow');
        }, plugin.settings.rotateTime);
      }
    }
    var renderStars = function(rating) {
      rating = Math.max(0, Math.min(5, Number(rating) || 0));

      var activeStars   = Math.floor(rating);          // full stars
      var fractional    = rating - activeStars;        // 0..1
      var hasPartial    = fractional > 0;
      var inactiveStars = 5 - activeStars - (hasPartial ? 1 : 0);

      var stars = "<div class='review-stars' itemprop='reviewRating' itemscope itemtype='http://schema.org/Rating'>"
                + "<meta itemprop='worstRating' content='1'/>"
                + "<meta itemprop='ratingValue' content='" + rating + "'/>"
                + "<meta itemprop='bestRating' content='5'/>"
                + "<ul class='list-unstyled py-0'>";

      // full stars
      for (var i = 0; i < activeStars; i++) {
        stars += "<li><i class='star'></i></li>";
      }

      // partial star (overlay a filled star on an inactive one)
      if (hasPartial) {
        var width = (fractional * 100).toFixed(2) + "%";
        stars += "<li style='position: relative;'>"
              +    "<i class='star inactive'></i>"
              +    "<i class='star' style='position:absolute;bottom:0;left:0;overflow:hidden;width:" + width + ";'></i>"
              +  "</li>";
      }

      // remaining empty stars
      for (var j = 0; j < inactiveStars; j++) {
        stars += "<li><i class='star inactive'></i></li>";
      }

      stars += "</ul></div>";
      return stars;
    };
    var convertTime = function(UNIX_timestamp) {
      var a = new Date(UNIX_timestamp * 1000);
      var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
      var time = months[a.getMonth()] + ' ' + a.getDate() + ', ' + a.getFullYear();
      return time;
    }
    var addSchemaMarkup = function(element, placeData) {
      if(element instanceof jQuery){
        var schema = plugin.settings.schema;
        var schemaMarkup = '<span itemscope="" itemtype="http://schema.org/' + schema.type + '">';

        schemaMarkup += generateSchemaRatingMarkup(placeData, schema);
        schemaMarkup += '</span>';

        element.append(schemaMarkup);
      }
    }

    var generateSchemaRatingMarkup = function(placeData, schema) {
      var reviews = placeData.reviews;
      var rating = placeData.rating;
      var ratingsTotal = placeData.user_ratings_total;
      var lastIndex = reviews.length - 1;
      var reviewPointTotal = 0;
      var activeStars = parseInt(rating);
      var inactiveStars = 5 - activeStars;
      var width = (rating - activeStars) * 100 + '%';

      for (var i = lastIndex; i >= 0; i--) {
        reviewPointTotal += reviews[i].rating;
      };

      var averageReview = reviewPointTotal / ( reviews.length );

      var stars = "<div class='review-stars d-inline-block mx-2' itemprop='reviewRating' itemscope itemtype='http://schema.org/Rating'><meta itemprop='worstRating' content='1'/><meta itemprop='ratingValue' content='" + rating + "'/><meta itemprop='bestRating' content='5'/><ul class='list-unstyled py-0'>";
      // fill in gold stars
      for (var i = 0; i < activeStars; i++) {
        stars += "<li><i class='star'></i></li>";
      };
     // fill in empty stars
     if(inactiveStars > 0){
      for (var i = 0; i < inactiveStars; i++) {
          if (i === 0) {
              stars += "<li style='position: relative;'><i class='star inactive'></i><i class='star' style='position: absolute;bottom: 0;left: 0;overflow: hidden;width: "+width+"'></i></li>";
          } else {
              stars += "<li><i class='star inactive'></i></li>";
          }
      };
    }
    stars = stars+"</ul></div>";
      // return stars;

      return schema.beforeText + ''
      +  '<span itemprop="aggregateRating" itemscope="" itemtype="http://schema.org/AggregateRating">'
      +  '<span itemprop="ratingValue" class="h2">' + rating + stars + '</span> '
      +  schema.middleText + ' <span itemprop="ratingCount">' + ratingsTotal + '</span> '
      +  schema.afterText
      +  '</span>'

    }

    plugin.init();

  }
  $.fn.googlePlaces = function(options) {

    return this.each(function() {
      if (undefined == $(this).data('googlePlaces')) {
        var plugin = new $.googlePlaces(this, options);
        $(this).data('googlePlaces', plugin);
      }
    });

  }
})(jQuery);