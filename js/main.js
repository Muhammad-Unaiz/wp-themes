/**
 * Unice Hair theme front-end behaviour.
 * Adapted from the original static mockup to work with live WordPress /
 * WooCommerce markup (real cart AJAX, dynamic hero slides, etc).
 */
( function ( $ ) {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {

		/* ===== HEADER SEARCH ===== */
		var searchToggle = document.getElementById( 'headerSearchToggle' ) || document.querySelector( '.header-search-toggle' );
		var searchBox    = document.getElementById( 'headerSearchBox' );
		var searchInput  = document.getElementById( 'headerSearchInput' );
		var searchClose  = document.getElementById( 'headerSearchClose' );

		function openHeaderSearch() {
			if ( ! searchBox ) return;
			searchBox.classList.add( 'active' );
			if ( searchInput ) {
				setTimeout( function () {
					searchInput.focus();
				}, 80 );
			}
		}

		function closeHeaderSearch() {
			if ( searchBox ) {
				searchBox.classList.remove( 'active' );
			}
		}

		if ( searchToggle ) {
			searchToggle.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				openHeaderSearch();
			} );
		}

		if ( searchClose ) {
			searchClose.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				closeHeaderSearch();
			} );
		}

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				closeHeaderSearch();
			}
		} );

		document.addEventListener( 'click', function ( e ) {
			if (
				searchBox &&
				searchBox.classList.contains( 'active' ) &&
				! searchBox.contains( e.target ) &&
				searchToggle &&
				! searchToggle.contains( e.target )
			) {
				closeHeaderSearch();
			}
		} );

		/* If this is already a search URL, keep the keyword in the field. */
		if ( searchInput ) {
			var currentSearch = new URLSearchParams( window.location.search ).get( 's' ) || '';
			if ( currentSearch ) {
				searchInput.value = currentSearch;
			}
		}

		/* ===== HERO SLIDER ===== */
		var slides = document.querySelectorAll( '.hero-slide' );
		var dots   = document.querySelectorAll( '.hero-dots .dot' );
		var current = 0;
		var timer;

		function goToSlide( n ) {
			if ( ! slides.length ) {
				return;
			}
			slides[ current ].classList.remove( 'active' );
			if ( dots[ current ] ) {
				dots[ current ].classList.remove( 'active' );
			}
			current = n;
			slides[ current ].classList.add( 'active' );
			if ( dots[ current ] ) {
				dots[ current ].classList.add( 'active' );
			}
		}

		function nextSlide() {
			goToSlide( ( current + 1 ) % slides.length );
			resetTimer();
		}

		function prevSlide() {
			goToSlide( ( current - 1 + slides.length ) % slides.length );
			resetTimer();
		}

		function resetTimer() {
			clearInterval( timer );
			if ( slides.length > 1 ) {
				timer = setInterval( nextSlide, 5000 );
			}
		}

		if ( slides.length ) {
			resetTimer();
			document.querySelectorAll( '.hero-dots .dot' ).forEach( function ( dot, i ) {
				dot.addEventListener( 'click', function () {
					goToSlide( i );
					resetTimer();
				} );
			} );
			var prevBtn = document.querySelector( '.hero-prev' );
			var nextBtn = document.querySelector( '.hero-next' );
			if ( prevBtn ) prevBtn.addEventListener( 'click', prevSlide );
			if ( nextBtn ) nextBtn.addEventListener( 'click', nextSlide );
		}

		/* ===== ANNOUNCEMENT BAR ROTATOR ===== */
		var annSlides = document.querySelectorAll( '.announcement-slide' );
		var annCurrent = 0;
		if ( annSlides.length > 1 ) {
			setInterval( function () {
				annSlides[ annCurrent ].classList.remove( 'active' );
				annCurrent = ( annCurrent + 1 ) % annSlides.length;
				annSlides[ annCurrent ].classList.add( 'active' );
			}, 3500 );
		}

		/* ===== COUNTDOWN TIMER ===== */
		var countdownEl = document.querySelector( '.countdown' );
		if ( countdownEl ) {
			var hours = parseInt( countdownEl.getAttribute( 'data-countdown-hours' ), 10 ) || 12;
			var endTime = Date.now() + hours * 3600000;

			function updateCountdown() {
				var remaining = Math.max( 0, endTime - Date.now() );
				var h = Math.floor( remaining / 3600000 );
				var m = Math.floor( ( remaining % 3600000 ) / 60000 );
				var s = Math.floor( ( remaining % 60000 ) / 1000 );
				var hEl = document.getElementById( 'hours' );
				var mEl = document.getElementById( 'minutes' );
				var sEl = document.getElementById( 'seconds' );
				if ( hEl ) hEl.textContent = String( h ).padStart( 2, '0' );
				if ( mEl ) mEl.textContent = String( m ).padStart( 2, '0' );
				if ( sEl ) sEl.textContent = String( s ).padStart( 2, '0' );
			}
			updateCountdown();
			setInterval( updateCountdown, 1000 );
		}

		/* ===== BACK TO TOP ===== */
		var backToTop = document.getElementById( 'backToTop' );
		if ( backToTop ) {
			window.addEventListener( 'scroll', function () {
				if ( window.scrollY > 400 ) {
					backToTop.classList.add( 'visible' );
				} else {
					backToTop.classList.remove( 'visible' );
				}
			} );
			backToTop.addEventListener( 'click', function () {
				window.scrollTo( { top: 0, behavior: 'smooth' } );
			} );
		}

		/* ===== CART DRAWER ===== */
		var cartTrigger = document.getElementById( 'cartDrawerTrigger' );
		var cartDrawer  = document.getElementById( 'cartDrawer' );
		var cartOverlay = document.getElementById( 'cartOverlay' );
		var cartClose   = document.getElementById( 'cartDrawerClose' );

		function openCart() {
			if ( cartDrawer ) cartDrawer.classList.add( 'open' );
			if ( cartOverlay ) cartOverlay.classList.add( 'open' );
			document.body.style.overflow = 'hidden';
		}

		function closeCart() {
			if ( cartDrawer ) cartDrawer.classList.remove( 'open' );
			if ( cartOverlay ) cartOverlay.classList.remove( 'open' );
			document.body.style.overflow = '';
		}

		if ( cartTrigger ) {
			cartTrigger.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				openCart();
			} );
		}
		if ( cartClose ) {
			cartClose.addEventListener( 'click', closeCart );
		}
		if ( cartOverlay ) {
			cartOverlay.addEventListener( 'click', closeCart );
		}
		// Delegate clicks on the "remove item" link inside the drawer (WooCommerce swaps this markup via AJAX).
		document.addEventListener( 'click', function ( e ) {
			if ( e.target && e.target.closest && e.target.closest( '.cart-drawer .remove_from_cart_button' ) ) {
				// Let WooCommerce's own core script handle the AJAX removal; just keep the drawer open.
			}
		} );

		/* ===== WISHLIST TOGGLE (visual only — no backend) ===== */
		document.querySelectorAll( '.wishlist-btn' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				var icon = this.querySelector( 'i' );
				icon.classList.toggle( 'fa-solid' );
				icon.style.color = icon.style.color === 'rgb(229, 57, 53)' ? '' : '#e53935';
			} );
		} );

		/* ===== NEWSLETTER (front-end only placeholder — wire to your ESP) ===== */
		var newsletterForm = document.getElementById( 'unice-newsletter-form' );
		if ( newsletterForm ) {
			newsletterForm.addEventListener( 'submit', function ( e ) {
				e.preventDefault();
				var input = newsletterForm.querySelector( 'input' );
				var btn = newsletterForm.querySelector( 'button' );
				if ( ! input.value.includes( '@' ) ) {
					input.style.border = '2px solid #e53935';
					return;
				}
				var original = btn.textContent;
				btn.textContent = '✓ Subscribed!';
				btn.style.background = '#4caf50';
				input.value = '';
				setTimeout( function () {
					btn.textContent = original;
					btn.style.background = '';
				}, 3000 );
			} );
		}

		/* ===== SCROLL REVEAL ===== */
		if ( 'IntersectionObserver' in window ) {
			var observer = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.style.opacity = '1';
						entry.target.style.transform = 'translateY(0)';
					}
				} );
			}, { threshold: 0.1 } );

			document.querySelectorAll( '.product-card, .cat-card, .why-card, .review-card, .trust-detail-card, .woocommerce ul.products li.product' ).forEach( function ( el ) {
				el.style.opacity = '0';
				el.style.transform = 'translateY(20px)';
				el.style.transition = 'opacity 0.5s ease, transform 0.5s ease, box-shadow 0.2s, transform 0.2s';
				observer.observe( el );
			} );
		}

		/* ===== VARIABLE PRODUCT QUICK-SELECT (homepage product cards) ===== */
		unice_init_variation_cards();
	} );

	/**
	 * Wires up every ".card-variations" block: clicking a pill resolves the
	 * matching variation (price + stock), and the "Add to Cart" button below
	 * fires a direct WooCommerce AJAX add — no page reload, no product-page visit.
	 */
	function unice_init_variation_cards() {
		if ( window.__uniceCardInit ) {
			// woocommerce/loop/content-product-card.php ships its own
			// self-contained inline script that already handles variation
			// selection and add-to-cart for every .product-card on the page.
			// If it's present, defer to it entirely rather than attaching a
			// second set of click listeners to the same buttons/pills.
			return;
		}
		document.querySelectorAll( '.card-variations' ).forEach( function ( wrap ) {
			try {
				unice_init_single_variation_card( wrap );
			} catch ( err ) {
				// A quirk in one product's variation data (e.g. an unusual
				// attribute value) should never prevent other product cards
				// on the page from working.
				if ( window.console && console.warn ) {
					console.warn( 'Unice: could not initialize variation card', wrap, err );
				}
			}
		} );
	}

	function unice_init_single_variation_card( wrap ) {
			var card = wrap.closest( '.product-card' );
			if ( ! card ) {
				return;
			}
			var button = card.querySelector( '.variation-quick-add' );
			var priceEl = card.querySelector( '.product-price' );
			var variations = [];
			try {
				variations = JSON.parse( wrap.getAttribute( 'data-variations' ) || '[]' );
			} catch ( err ) {
				variations = [];
			}

			function getSelectedAttributes() {
				var selected = {};
				wrap.querySelectorAll( '.variation-attr-group' ).forEach( function ( group ) {
					var activePill = group.querySelector( '.variation-pill.active' );
					var attrKey = group.getAttribute( 'data-attribute' );
					if ( activePill ) {
						selected[ attrKey ] = activePill.getAttribute( 'data-value' );
					}
				} );
				return selected;
			}

			function findMatchingVariation( selected ) {
				var groupCount = wrap.querySelectorAll( '.variation-attr-group' ).length;
				if ( Object.keys( selected ).length < groupCount ) {
					return null;
				}
				return variations.find( function ( v ) {
					return Object.keys( selected ).every( function ( key ) {
						var variationValue = v.attributes[ key ];
						// An empty string in WooCommerce variation data means "Any" for that attribute.
						return ! variationValue || variationValue === selected[ key ];
					} );
				} ) || null;
			}

			function refreshUI() {
				var selected = getSelectedAttributes();
				var match = findMatchingVariation( selected );

				button.classList.remove( 'out-of-stock', 'added' );

				if ( ! match ) {
					button.disabled = true;
					button.textContent = 'Select Options';
					button.setAttribute( 'data-variation_id', '' );
					return;
				}

				button.setAttribute( 'data-variation_id', match.variation_id );

				if ( priceEl && match.price_html ) {
					priceEl.innerHTML = match.price_html;
				}

				if ( match.in_stock ) {
					button.disabled = false;
					button.textContent = 'Quick Add';
				} else {
					button.disabled = true;
					button.classList.add( 'out-of-stock' );
					button.textContent = 'Out of Stock';
				}
			}

			// Pre-select the first fully in-stock variation on load, if one exists.
			// NOTE: match by comparing dataset values in JS rather than building a CSS
			// selector string — attribute values often contain characters like a
			// double-quote (e.g. 18", 20" for inches) that would break a selector
			// built via string concatenation.
			var firstInStock = variations.find( function ( v ) { return v.in_stock; } );
			if ( firstInStock ) {
				Object.keys( firstInStock.attributes ).forEach( function ( attrKey ) {
					var value = firstInStock.attributes[ attrKey ];
					if ( ! value ) {
						return;
					}
					wrap.querySelectorAll( '.variation-pill' ).forEach( function ( pill ) {
						if ( pill.getAttribute( 'data-attribute' ) === attrKey && pill.getAttribute( 'data-value' ) === value ) {
							pill.classList.add( 'active' );
						}
					} );
				} );
			}
			refreshUI();

			wrap.querySelectorAll( '.variation-pill' ).forEach( function ( pill ) {
				pill.addEventListener( 'click', function () {
					var group = pill.closest( '.variation-attr-group' );
					group.querySelectorAll( '.variation-pill' ).forEach( function ( p ) {
						p.classList.remove( 'active' );
					} );
					pill.classList.add( 'active' );
					refreshUI();
				} );
			} );

			if ( button ) {
				button.addEventListener( 'click', function () {
					var variationId = button.getAttribute( 'data-variation_id' );
					var productId   = button.getAttribute( 'data-product_id' );
					if ( ! variationId || button.disabled ) {
						return;
					}
					unice_ajax_add_variation_to_cart( productId, variationId, getSelectedAttributes(), button );
				} );
			}
	}

	/**
	 * Posts directly to WooCommerce's core add-to-cart AJAX endpoint (the
	 * same one wc-add-to-cart.js uses for simple products) so a variable
	 * product can be added straight from the homepage card.
	 */
	function unice_ajax_add_variation_to_cart( productId, variationId, attributes, button ) {
		// IMPORTANT: WooCommerce's own wc-ajax=add_to_cart endpoint only ever
		// reads product_id + quantity — it silently ignores variation_id and
		// attribute_* fields, which causes WC_Cart::add_to_cart() to fail
		// validation for variable products and redirect to the product page
		// with a "Please choose product options" notice. Our own endpoint
		// (registered in inc/woocommerce.php) properly forwards variation
		// data, so it's used here instead.
		var ajaxUrl = ( window.uniceData && window.uniceData.addToCartUrl ) || '';
		var nonce   = ( window.uniceData && window.uniceData.addToCartNonce ) || '';
		if ( ! ajaxUrl ) {
			return;
		}

		var formData = new FormData();
		formData.append( 'product_id', productId );
		formData.append( 'variation_id', variationId );
		formData.append( 'quantity', 1 );
		if ( nonce ) {
			formData.append( 'nonce', nonce );
		}
		Object.keys( attributes ).forEach( function ( key ) {
			formData.append( key, attributes[ key ] );
		} );

		button.classList.add( 'loading' );
		var originalText = button.textContent;
		button.textContent = 'Adding…';

		fetch( ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData,
		} )
			.then( function ( response ) { return response.json(); } )
			.then( function ( data ) {
				button.classList.remove( 'loading' );
				if ( data && ! data.error ) {
					button.classList.add( 'added' );
					button.textContent = '✓ Added';
					setTimeout( function () {
						button.classList.remove( 'added' );
						button.textContent = originalText;
					}, 2000 );

					if ( typeof jQuery !== 'undefined' ) {
						jQuery( document.body ).trigger( 'added_to_cart', [ data.fragments, data.cart_hash, jQuery( button ) ] );
					}
				} else {
					button.textContent = originalText;
					if ( data && data.error && data.product_url ) {
						window.location.href = data.product_url;
					}
				}
			} )
			.catch( function () {
				button.classList.remove( 'loading' );
				button.textContent = originalText;
			} );
	}

	/* ===== WOOCOMMERCE: open the cart drawer automatically after AJAX add-to-cart ===== */
	if ( typeof jQuery !== 'undefined' ) {
		jQuery( document.body ).on( 'added_to_cart', function () {
			var cartDrawer  = document.getElementById( 'cartDrawer' );
			var cartOverlay = document.getElementById( 'cartOverlay' );
			if ( cartDrawer && cartOverlay ) {
				cartDrawer.classList.add( 'open' );
				cartOverlay.classList.add( 'open' );
				document.body.style.overflow = 'hidden';
			}
		} );
	}

} )( typeof jQuery !== 'undefined' ? jQuery : function () {} );

// Main Page Category Slider
new Swiper('.category-slider',{

    slidesPerView:6,
    spaceBetween:25,

    pagination:{
        el:'.swiper-pagination',
        clickable:true,
    },

    breakpoints:{

        320:{
            slidesPerView:2,
            spaceBetween:15
        },

        576:{
            slidesPerView:3
        },

        768:{
            slidesPerView:4
        },

        1200:{
            slidesPerView:6
        }

    }

});

/* ===== ARCHIVE MOBILE FILTER DRAWER ===== */
(function() {
    'use strict';

    var trigger = document.getElementById('mobileFilterTrigger');
    var closeBtn = document.getElementById('mobileFilterClose');
    var sidebar = document.getElementById('productFilterSidebar');
    var backdrop = document.getElementById('mobileFilterBackdrop');

    if (!trigger || !sidebar) return;

    function openFilters() {
        sidebar.classList.add('is-open');
        if (backdrop) backdrop.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
        document.body.classList.add('filter-drawer-open');
    }

    function closeFilters() {
        sidebar.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('filter-drawer-open');
    }

    trigger.addEventListener('click', openFilters);
    if (closeBtn) closeBtn.addEventListener('click', closeFilters);
    if (backdrop) backdrop.addEventListener('click', closeFilters);

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeFilters();
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) closeFilters();
    });
})();

/**
 * Dynamic Product Filters - AJAX handler
 */
(function() {
    'use strict';

    var filterAjax = window.unice_ajax || {
        ajax_url: window.uniceData ? window.uniceData.ajaxUrl : '',
        nonce: window.uniceData ? window.uniceData.filterNonce : ''
    };

    var grid = document.getElementById('products-grid');
    var paginationWrap = document.getElementById('pagination-wrap');
    var activeFiltersWrap = document.getElementById('active-filters');
    var resultsCount = document.getElementById('results-count');
    var clearBtn = document.getElementById('clear-all-filters');
    var form = document.getElementById('product-filter-form');

    if (!grid || !form) return;

    var currentPage = 1;

    /*
     * Get search keyword from URL.
     *
     * Example:
     * /shop/?s=curly
     */
    function getSearchQuery() {
        var params = new URLSearchParams(window.location.search);
        return params.get('s') || '';
    }

    function getSort() {
        var params = new URLSearchParams(window.location.search);
        return params.get('sort') || 'default';
    }

    /*
     * Prevent native form submission.
     */
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        var searchInput = document.getElementById('archiveFilterSearch');
        var search = searchInput ? searchInput.value.trim() : '';
        var url = new URL(window.location.href);

        if (search) {
            url.searchParams.set('s', search);
            url.searchParams.set('post_type', 'product');
        } else {
            url.searchParams.delete('s');
            url.searchParams.delete('post_type');
        }

        url.searchParams.delete('paged');

        window.history.pushState(
            { filters: getFilterState(), search: search, page: 1 },
            '',
            url.pathname + (url.search ? '?' + url.searchParams.toString() : '') + url.hash
        );

        var clearSearch = document.getElementById('archiveFilterSearchClear');
        if (clearSearch) clearSearch.hidden = !search;

        fetchProducts(1, false);

        if (window.innerWidth <= 768) {
            var sidebar = document.getElementById('productFilterSidebar');
            var backdrop = document.getElementById('mobileFilterBackdrop');
            var trigger = document.getElementById('mobileFilterTrigger');
            if (sidebar) sidebar.classList.remove('is-open');
            if (backdrop) backdrop.classList.remove('is-open');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('filter-drawer-open');
        }
    });

    /*
     * Collect current taxonomy filter state from form.
     */
    function getFilterState() {
        var state = {};
        var formData = new FormData(form);

        for (var pair of formData.entries()) {
            var key = pair[0].replace(/\[\]$/, '');
            var value = pair[1];

            if (!value) continue;

            if (!state[key]) {
                state[key] = [];
            }

            state[key].push(value);
        }

        return state;
    }

    /*
     * Build archive URL.
     *
     * Search is kept separately as ?s=
     *
     * Example:
     * /shop/?s=curly&pa_length[]=18-inch
     */
    function buildUrl(state, page) {
        var params = new URLSearchParams();

        var search = getSearchQuery();

        if (search) {
            params.set('s', search);
            params.set('post_type', 'product');
        }

        var sort = getSort();
        if (sort && sort !== 'default') {
            params.set('sort', sort);
        }

        for (var tax in state) {
            if (state.hasOwnProperty(tax)) {

                state[tax].forEach(function(value) {

                    if (value) {
                        params.append(tax + '[]', value);
                    }

                });
            }
        }

        if (page > 1) {
            params.set('paged', page);
        }

        var queryString = params.toString();

        return queryString ? '?' + queryString : window.location.pathname;
    }

    /*
     * Main AJAX fetch.
     */
    function fetchProducts(page, pushState) {

        if (typeof page === 'undefined') {
            page = 1;
        }

        if (typeof pushState === 'undefined') {
            pushState = true;
        }

        var state = getFilterState();
        var search = getSearchQuery();
        var sort = getSort();

        currentPage = page;

        grid.classList.add('loading');

        var payload = new FormData();

        payload.append(
            'action',
            'unice_filter_products'
        );

        payload.append(
            'nonce',
            filterAjax.nonce
        );

        payload.append(
            'paged',
            page
        );

        payload.append(
            'filters',
            JSON.stringify(state)
        );

        /*
         * Send search keyword to PHP.
         */
        payload.append(
            'search',
            search
        );

        payload.append(
            'sort',
            sort
        );

        fetch(filterAjax.ajax_url, {
            method: 'POST',
            body: payload
        })

        .then(function(response) {
            return response.json();
        })

        .then(function(data) {

            if (!data.success) {
                grid.classList.remove('loading');
                return;
            }

            grid.innerHTML = data.data.products;

            if (paginationWrap) {
                paginationWrap.innerHTML = data.data.pagination;
            }

            if (activeFiltersWrap) {
                activeFiltersWrap.innerHTML = data.data.chips;
            }

            if (resultsCount) {
                resultsCount.textContent =
                    data.data.count + ' Results';
            }

            /*
             * Only taxonomy filters determine clear button.
             * Search is handled separately.
             */
            var hasFilters =
                Object.keys(state).length > 0;

            if (clearBtn) {
                clearBtn.style.display =
                    hasFilters ? 'block' : 'none';
            }

            /*
             * Update browser URL.
             */
            if (pushState) {

                var url = buildUrl(
                    state,
                    page
                );

                window.history.pushState(
                    {
                        filters: state,
                        search: search,
                        sort: sort,
                        page: page
                    },
                    '',
                    url
                );
            }

            grid.classList.remove('loading');

            bindPagination();
            bindSearchChip();
            bindChips();
            bindAddToCart();

            /*
             * Re-init scroll reveal.
             */
            if ('IntersectionObserver' in window) {

                var observer =
                    new IntersectionObserver(
                        function(entries) {

                            entries.forEach(function(entry) {

                                if (entry.isIntersecting) {

                                    entry.target.style.opacity = '1';

                                    entry.target.style.transform =
                                        'translateY(0)';
                                }

                            });

                        },
                        {
                            threshold: 0.1
                        }
                    );

                grid.querySelectorAll(
                    '.product-card'
                ).forEach(function(el) {

                    el.style.opacity = '0';

                    el.style.transform =
                        'translateY(20px)';

                    el.style.transition =
                        'opacity 0.5s ease, transform 0.5s ease';

                    observer.observe(el);
                });
            }

        })

        .catch(function(error) {

            console.error(
                'Product filter error:',
                error
            );

            grid.classList.remove('loading');
        });
    }

    /*
     * Sort changes.
     */
    (function bindSort() {
        var sortSelect = document.getElementById('productSort');
        if (!sortSelect) return;

        sortSelect.addEventListener('change', function() {
            var url = new URL(window.location.href);
            var value = sortSelect.value || 'default';

            if (value === 'default') {
                url.searchParams.delete('sort');
            } else {
                url.searchParams.set('sort', value);
            }

            url.searchParams.delete('paged');

            window.history.pushState(
                {
                    filters: getFilterState(),
                    search: getSearchQuery(),
                    sort: value,
                    page: 1
                },
                '',
                url.pathname + (url.search ? '?' + url.searchParams.toString() : '') + url.hash
            );

            fetchProducts(1, false);
        });
    })();

    /*
     * Checkbox changes.
     */
    form.querySelectorAll(
        'input[type="checkbox"]'
    ).forEach(function(cb) {

        cb.addEventListener(
            'change',
            function() {

                currentPage = 1;

                fetchProducts(1);
            }
        );
    });

    /*
     * Pagination.
     */
    function bindPagination() {

        if (!paginationWrap) return;

        paginationWrap.querySelectorAll(
            'a.page-numbers'
        ).forEach(function(link) {

            link.addEventListener(
                'click',
                function(e) {

                    e.preventDefault();

                    var href =
                        new URL(
                            link.href,
                            window.location.origin
                        );

                    var page =
                        parseInt(
                            href.searchParams.get('paged')
                        ) || 1;

                    fetchProducts(page);

                    grid.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            );
        });
    }

    bindPagination();

    /*
     * Clear the search keyword without clearing taxonomy filters.
     */
    function bindSearchChip() {
        if (!activeFiltersWrap) return;

        var searchChip = activeFiltersWrap.querySelector('.search-filter-chip');
        if (!searchChip) return;

        var button = searchChip.querySelector('.clear-search-chip');
        if (!button) return;

        button.addEventListener('click', function() {
            var url = new URL(window.location.href);

            url.searchParams.delete('s');
            url.searchParams.delete('post_type');
            url.searchParams.delete('paged');

            var sidebarSearch = document.getElementById('archiveFilterSearch');
            var sidebarSearchClear = document.getElementById('archiveFilterSearchClear');
            if (sidebarSearch) sidebarSearch.value = '';
            if (sidebarSearchClear) sidebarSearchClear.hidden = true;

            window.history.pushState(
                {
                    filters: getFilterState(),
                    search: '',
                    sort: getSort(),
                    page: 1
                },
                '',
                url.pathname + (url.search ? '?' + url.searchParams.toString() : '') + url.hash
            );

            fetchProducts(1, false);
        });
    }

    bindSearchChip();

    /*
     * Sidebar search input.
     */
    (function bindSidebarSearch() {
        var input = document.getElementById('archiveFilterSearch');
        var clear = document.getElementById('archiveFilterSearchClear');

        if (!input) return;

        function syncClearButton() {
            if (clear) clear.hidden = !input.value.trim();
        }

        syncClearButton();
        input.addEventListener('input', syncClearButton);

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                form.dispatchEvent(new Event('submit', { cancelable: true }));
            }
        });

        if (clear) {
            clear.addEventListener('click', function() {
                input.value = '';
                syncClearButton();
                form.dispatchEvent(new Event('submit', { cancelable: true }));
                input.focus();
            });
        }
    })();

    /*
     * Active filter chip removal.
     */
    function bindChips() {

        if (!activeFiltersWrap) return;

        activeFiltersWrap.querySelectorAll(
            '.filter-chip'
        ).forEach(function(chip) {

            var button =
                chip.querySelector('button');

            if (!button) return;

            button.addEventListener(
                'click',
                function() {

                    var tax =
                        chip.dataset.tax;

                    var slug =
                        chip.dataset.slug;

                    var input =
                        form.querySelector(
                            'input[name="' +
                            tax +
                            '[]"][value="' +
                            slug +
                            '"]'
                        );

                    if (input) {

                        input.checked = false;

                        fetchProducts(1);
                    }
                }
            );
        });
    }

    bindChips();

    /*
     * Clear taxonomy filters.
     *
     * Search keyword remains active.
     */
    if (clearBtn) {

        clearBtn.addEventListener(
            'click',
            function() {

                form.querySelectorAll(
                    'input[type="checkbox"]'
                ).forEach(function(cb) {

                    cb.checked = false;
                });

                fetchProducts(1);
            }
        );
    }

    /*
     * Browser back/forward.
     */
    window.addEventListener(
        'popstate',
        function(e) {

            var state =
                e.state &&
                e.state.filters
                    ? e.state.filters
                    : {};

            /*
             * Clear checkboxes.
             */
            form.querySelectorAll(
                'input[type="checkbox"]'
            ).forEach(function(cb) {

                cb.checked = false;
            });

            /* Restore selected sort. */
            var sortSelect = document.getElementById('productSort');
            if (sortSelect) {
                sortSelect.value = (e.state && e.state.sort) ? e.state.sort : getSort();
            }

            /*
             * Restore filters.
             */
            for (var tax in state) {

                if (
                    state.hasOwnProperty(tax)
                ) {

                    state[tax].forEach(
                        function(slug) {

                            var input =
                                form.querySelector(
                                    'input[name="' +
                                    tax +
                                    '[]"][value="' +
                                    slug +
                                    '"]'
                                );

                            if (input) {
                                input.checked = true;
                            }
                        }
                    );
                }
            }

            fetchProducts(
                e.state && e.state.page
                    ? e.state.page
                    : 1,
                false
            );
        }
    );

    /*
     * Add to cart.
     */
    function bindAddToCart() {

        document.querySelectorAll(
            '.add-to-cart-btn'
        ).forEach(function(btn) {

            btn.addEventListener(
                'click',
                function(e) {

                    e.preventDefault();

                    var id =
                        btn.dataset.product_id;

                    if (!id) return;

                    btn.style.opacity = '0.5';

                    var data =
                        new FormData();

                    data.append(
                        'action',
                        'woocommerce_ajax_add_to_cart'
                    );

                    data.append(
                        'product_id',
                        id
                    );

                    data.append(
                        'quantity',
                        1
                    );

                    var ajaxUrl =
                        (
                            typeof wc_add_to_cart_params !==
                            'undefined' &&
                            wc_add_to_cart_params.ajax_url
                        )
                        ? wc_add_to_cart_params.ajax_url
                        : filterAjax.ajax_url;

                    fetch(ajaxUrl, {
                        method: 'POST',
                        body: data
                    })

                    .then(function() {

                        btn.style.opacity = '1';

                        btn.style.background =
                            '#1a1a1a';

                        btn.style.color =
                            '#fff';

                        setTimeout(function() {

                            btn.style.background =
                                '';

                            btn.style.color =
                                '';

                        }, 1000);

                        document.body.dispatchEvent(
                            new Event('added_to_cart')
                        );
                    });
                }
            );
        });
    }

    bindAddToCart();

})();