! function(e) {
    "use strict";
    e(window).on("load", (function() {
        e(".preloader").fadeOut()
    })), e(".preloader").length > 0 && e(".preloaderCls").each((function() {
        e(this).on("click", (function(t) {
            t.preventDefault(), e(".preloader").css("display", "none")
        }))
    })), e.fn.vsmobilemenu = function(t) {
        var a = e.extend({
            menuToggleBtn: ".as-menu-toggle",
            bodyToggleClass: "as-body-visible",
            subMenuClass: "as-submenu",
            subMenuParent: "as-item-has-children",
            subMenuParentToggle: "as-active",
            meanExpandClass: "as-mean-expand",
            appendElement: '<span class="as-mean-expand"></span>',
            subMenuToggleClass: "as-open",
            toggleSpeed: 400
        }, t);
        return this.each((function() {
            var t = e(this);

            function s() {
                t.toggleClass(a.bodyToggleClass);
                var s = "." + a.subMenuClass;
                e(s).each((function() {
                    e(this).hasClass(a.subMenuToggleClass) && (e(this).removeClass(a.subMenuToggleClass), e(this).css("display", "none"), e(this).parent().removeClass(a.subMenuParentToggle))
                }))
            }
            t.find("li").each((function() {
                var t = e(this).find("ul");
                t.addClass(a.subMenuClass), t.css("display", "none"), t.parent().addClass(a.subMenuParent), t.prev("a").append(a.appendElement), t.next("a").append(a.appendElement)
            }));
            var n = "." + a.meanExpandClass;
            e(n).each((function() {
                e(this).on("click", (function(t) {
                    var s;
                    t.preventDefault(), s = e(this).parent(), e(s).next("ul").length > 0 ? (e(s).parent().toggleClass(a.subMenuParentToggle), e(s).next("ul").slideToggle(a.toggleSpeed), e(s).next("ul").toggleClass(a.subMenuToggleClass)) : e(s).prev("ul").length > 0 && (e(s).parent().toggleClass(a.subMenuParentToggle), e(s).prev("ul").slideToggle(a.toggleSpeed), e(s).prev("ul").toggleClass(a.subMenuToggleClass))
                }))
            })), e(a.menuToggleBtn).each((function() {
                e(this).on("click", (function() {
                    s()
                }))
            })), t.on("click", (function(e) {
                e.stopPropagation(), s()
            })), t.find("div").on("click", (function(e) {
                e.stopPropagation()
            }))
        }))
    }, e(".as-menu-wrapper").vsmobilemenu();
    var t = "";
    e(window).on("scroll", (function() {
        var a, s, n, o, i;
        a = e(".sticky-active"), s = "active", n = "will-sticky", o = e(window).scrollTop(), i = a.css("height"), a.parent().css("min-height", i), e(window).scrollTop() > 800 ? (a.parent().addClass(n), o > t ? a.removeClass(s) : a.addClass(s)) : (a.parent().css("min-height", "").removeClass(n), a.removeClass(s)), t = o, e(this).scrollTop() > 500 ? e(".scrollToTop").addClass("show") : e(".scrollToTop").removeClass("show")
    })), e(".scrollToTop").each((function() {
        e(this).on("click", (function(a) {
            return a.preventDefault(), e("html, body").animate({
                scrollTop: 0
            }, t / 3), !1
        }))
    })), e("[data-bg-src]").length > 0 && e("[data-bg-src]").each((function() {
        var t = e(this).attr("data-bg-src");
        e(this).css("background-image", "url(" + t + ")"), e(this).removeAttr("data-bg-src").addClass("background-image")
    })), e("[data-mask-src]").length > 0 && e("[data-mask-src]").each((function() {
        var t = e(this).attr("data-mask-src");
        e(this).css({
            "mask-image": "url(" + t + ")",
            "-webkit-mask-image": "url(" + t + ")"
        }), e(this).removeAttr("data-mask-src")
    })), e(".as-carousel").each((function() {
        var t = e(this);

        function a(e) {
            return t.data(e)
        }
        var s = '<button type="button" class="slick-prev"><i class="' + a("prev-arrow") + '"></i></button>',
            n = '<button type="button" class="slick-next"><i class="' + a("next-arrow") + '"></i></button>';
        e("[data-slick-next]").each((function() {
            e(this).on("click", (function(t) {
                t.preventDefault(), e(e(this).data("slick-next")).slick("slickNext")
            }))
        })), e("[data-slick-prev]").each((function() {
            e(this).on("click", (function(t) {
                t.preventDefault(), e(e(this).data("slick-prev")).slick("slickPrev")
            }))
        })), 1 == a("arrows") && (t.closest(".arrow-wrap").length || t.closest(".container").parent().addClass("arrow-wrap")), t.slick({
            dots: !!a("dots"),
            fade: !!a("fade"),
            arrows: !!a("arrows"),
            speed: a("speed") ? a("speed") : 1e3,
            asNavFor: !!a("asnavfor") && a("asnavfor"),
            autoplay: 0 != a("autoplay"),
            infinite: 0 != a("infinite"),
            slidesToShow: a("slide-show") ? a("slide-show") : 1,
            adaptiveHeight: !!a("adaptive-height"),
            centerMode: !!a("center-mode"),
            autoplaySpeed: a("autoplay-speed") ? a("autoplay-speed") : 8e3,
            centerPadding: a("center-padding") ? a("center-padding") : "0",
            focusOnSelect: 0 != a("focuson-select"),
            pauseOnFocus: !!a("pauseon-focus"),
            pauseOnHover: !!a("pauseon-hover"),
            variableWidth: !!a("variable-width"),
            vertical: !!a("vertical"),
            verticalSwiping: !!a("vertical"),
            prevArrow: a("prev-arrow") ? s : '<button type="button" class="slick-prev"><i class="far fa-arrow-left"></i></button>',
            nextArrow: a("next-arrow") ? n : '<button type="button" class="slick-next"><i class="far fa-arrow-right"></i></button>',
            rtl: "rtl" == e("html").attr("dir"),
            responsive: [{
                breakpoint: 1600,
                settings: {
                    arrows: !!a("xl-arrows"),
                    dots: !!a("xl-dots"),
                    slidesToShow: a("xl-slide-show") ? a("xl-slide-show") : a("slide-show"),
                    centerMode: !!a("xl-center-mode"),
                    centerPadding: 0
                }
            }, {
                breakpoint: 1400,
                settings: {
                    arrows: !!a("ml-arrows"),
                    dots: !!a("ml-dots"),
                    slidesToShow: a("ml-slide-show") ? a("ml-slide-show") : a("slide-show"),
                    centerMode: !!a("ml-center-mode"),
                    centerPadding: 0
                }
            }, {
                breakpoint: 1200,
                settings: {
                    arrows: !!a("lg-arrows"),
                    dots: !!a("lg-dots"),
                    slidesToShow: a("lg-slide-show") ? a("lg-slide-show") : a("slide-show"),
                    centerMode: !!a("lg-center-mode") && a("lg-center-mode"),
                    centerPadding: 0
                }
            }, {
                breakpoint: 992,
                settings: {
                    arrows: !!a("md-arrows"),
                    dots: !!a("md-dots"),
                    slidesToShow: a("md-slide-show") ? a("md-slide-show") : 1,
                    centerMode: !!a("md-center-mode") && a("md-center-mode"),
                    centerPadding: 0
                }
            }, {
                breakpoint: 768,
                settings: {
                    arrows: !!a("sm-arrows"),
                    dots: !!a("sm-dots"),
                    slidesToShow: a("sm-slide-show") ? a("sm-slide-show") : 1,
                    centerMode: !!a("sm-center-mode") && a("sm-center-mode"),
                    centerPadding: 0
                }
            }, {
                breakpoint: 576,
                settings: {
                    arrows: !!a("xs-arrows"),
                    dots: !!a("xs-dots"),
                    slidesToShow: a("xs-slide-show") ? a("xs-slide-show") : 1,
                    centerMode: !!a("xs-center-mode") && a("xs-center-mode"),
                    centerPadding: 0
                }
            }]
        })
    })), e("[data-ani-duration]").each((function() {
        var t = e(this).data("ani-duration");
        e(this).css("animation-duration", t)
    })), e("[data-ani-delay]").each((function() {
        var t = e(this).data("ani-delay");
        e(this).css("animation-delay", t)
    })), e("[data-ani]").each((function() {
        var t = e(this).data("ani");
        e(this).addClass(t), e(".slick-current [data-ani]").addClass("as-animated")
    })), e(".as-carousel").on("afterChange", (function(t, a, s, n) {
        e(a.$slides).find("[data-ani]").removeClass("as-animated"), e(a.$slides[s]).find("[data-ani]").addClass("as-animated")
    }));
    var a, s, n, o = ".ajax-contact",
        i = "is-invalid",
        r = '[name="email"]',
        l = '[name="name"],[name="email"],[name="subject"],[name="message"]',
        c = e(".form-messages");

    function d() {
        var t = e(o).serialize();
        u() && jQuery.ajax({
            url: e(o).attr("action"),
            data: t,
            type: "POST"
        }).done((function(t) {
            c.removeClass("error"), c.addClass("success"), c.text(t), e(o + ' input:not([type="submit"]),' + o + " textarea").val("")
        })).fail((function(e) {
            c.removeClass("success"), c.addClass("error"), "" !== e.responseText ? c.html(e.responseText) : c.html("Oops! An error occured and your message could not be sent.")
        }))
    }

    function u() {
        var t, a = !0;
        return function(s) {
            s = s.split(",");
            for (var n = 0; n < s.length; n++) t = o + " " + s[n], e(t).val() ? (e(t).removeClass(i), a = !0) : (e(t).addClass(i), a = !1)
        }(l), e(r).val() && e(r).val().match(/^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/) ? (e(r).removeClass(i), a = !0) : (e(r).addClass(i), a = !1), a
    }
    if (e(o).on("submit", (function(e) {
            e.preventDefault(), d()
        })), e(".ajax-booking").length > 0) {
        o = ".ajax-booking", r = '[name="email"]', i = "is-invalid", l = '[name="name"],[name="number"],[name="email"],[name="s-destination"],[name="e-destination"],[name="passenger"],[name="date"],[name="time"],[name="vehicle"],[name="message"]', c = e(".form-messages");

        function d() {
            var t = e(o).serialize();
            u() && jQuery.ajax({
                url: e(o).attr("action"),
                data: t,
                type: "POST"
            }).done((function(t) {
                c.removeClass("error"), c.addClass("success"), c.text(t), e(o + ' input:not([type="submit"]),' + o + " textarea").val("")
            })).fail((function(e) {
                c.removeClass("success"), c.addClass("error"), "" !== e.responseText ? c.html(e.responseText) : c.html("Oops! An error occured and your message could not be sent.")
            }))
        }

        function u() {
            var t, a = !0;
            return function(s) {
                s = s.split(",");
                for (var n = 0; n < s.length; n++) t = o + " " + s[n], e(t).val() ? (e(t).removeClass(i), a = !0) : (e(t).addClass(i), a = !1)
            }(l), e(r).val() && e(r).val().match(/^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/) ? (e(r).removeClass(i), a = !0) : (e(r).addClass(i), a = !1), a
        }
        e(o).on("submit", (function(e) {
            e.preventDefault(), d()
        }))
    }

    function p(e) {
        return parseInt(e, 10)
    }
    a = ".sidemenu-wrapper", s = ".sideMenuCls", n = "show", e(".sideMenuToggler").on("click", (function(t) {
            t.preventDefault(), e(a).addClass(n)
        })), e(a).on("click", (function(t) {
            t.stopPropagation(), e(a).removeClass(n)
        })), e(a + " > div").on("click", (function(t) {
            t.stopPropagation(), e(a).addClass(n)
        })), e(s).on("click", (function(t) {
            t.preventDefault(), t.stopPropagation(), e(a).removeClass(n)
        })),
        function(t, a, s, n) {
            e(a).on("click", (function(a) {
                a.preventDefault(), e(t).addClass(n)
            })), e(t).on("click", (function(a) {
                a.stopPropagation(), e(t).removeClass(n)
            })), e(t).find("form").on("click", (function(a) {
                a.stopPropagation(), e(t).addClass(n)
            })), e(s).on("click", (function(a) {
                a.preventDefault(), a.stopPropagation(), e(t).removeClass(n)
            }))
        }(".popup-search-box", ".searchBoxToggler", ".searchClose", "show"), e(".popup-image").magnificPopup({
            type: "image",
            gallery: {
                enabled: !0
            }
        }), e(".popup-video").magnificPopup({
            type: "iframe"
        }), e(".popup-content").magnificPopup({
            type: "inline",
            midClick: !0
        }), e(".filter-active").imagesLoaded((function() {
            if (e(".filter-active").length > 0) {
                var t = e(".filter-active").isotope({
                    itemSelector: ".filter-item",
                    filter: "*",
                    masonry: {
                        columnWidth: 1
                    }
                });
                e(".filter-menu-active").on("click", "button", (function() {
                    var a = e(this).attr("data-filter");
                    t.isotope({
                        filter: a
                    })
                })), e(".filter-menu-active").on("click", "button", (function(t) {
                    t.preventDefault(), e(this).addClass("active"), e(this).siblings(".active").removeClass("active")
                }))
            }
        })), e(".filter-active-cat1").imagesLoaded((function() {
            if (e(".filter-active-cat1").length > 0) {
                var t = e(".filter-active-cat1").isotope({
                    itemSelector: ".filter-item",
                    filter: ".cat1",
                    masonry: {
                        columnWidth: 1
                    }
                });
                e(".filter-menu-active").on("click", "button", (function() {
                    var a = e(this).attr("data-filter");
                    t.isotope({
                        filter: a
                    })
                })), e(".filter-menu-active").on("click", "button", (function(t) {
                    t.preventDefault(), e(this).addClass("active"), e(this).siblings(".active").removeClass("active")
                }))
            }
        })), e(".date-pick").datetimepicker({
            timepicker: !1,
            datepicker: !0,
            format: "d-m-y",
            step: 10
        }), e(".time-pick").datetimepicker({
            datepicker: !1,
            format: "H:i",
            step: 30
        }), e(".counter-number").counterUp({
            delay: 10,
            time: 1e3
        }), e.fn.vsTab = function(t) {
            var a = e.extend({
                sliderTab: !1,
                tabButton: "button"
            }, t);
            e(this).each((function() {
                var t = e(this),
                    s = t.find(a.tabButton);
                t.append('<span class="indicator"></span>');
                var n = t.find(".indicator");
                if (s.on("click", (function(t) {
                        t.preventDefault();
                        var s = e(this);
                        s.addClass("active").siblings().removeClass("active"), a.sliderTab ? e(o).slick("slickGoTo", s.data("slide-go-to")) : r()
                    })), a.sliderTab) {
                    var o = t.data("asnavfor"),
                        i = 0;
                    s.each((function() {
                        var s = e(this);
                        s.attr("data-slide-go-to", i), i++, s.hasClass("active") && e(o).slick("slickGoTo", s.data("slide-go-to")), e(o).on("beforeChange", (function(e, s, n, o) {
                            t.find(a.tabButton + '[data-slide-go-to="' + o + '"]').addClass("active").siblings().removeClass("active"), r()
                        }))
                    }))
                }

                function r() {
                    var o = t.find(a.tabButton + ".active"),
                        i = o.css("height"),
                        r = o.css("width"),
                        l = o.position().top + "px",
                        c = o.position().left + "px";
                    n.get(0).style.setProperty("--height-set", i), n.get(0).style.setProperty("--width-set", r), n.get(0).style.setProperty("--pos-y", l), n.get(0).style.setProperty("--pos-x", c), e(s).first().position().left == o.position().left ? n.addClass("start").removeClass("center").removeClass("end") : e(s).last().position().left == o.position().left ? n.addClass("end").removeClass("center").removeClass("start") : n.addClass("center").removeClass("start").removeClass("end")
                }
                r()
            }))
        }, e(".taxi-tab").length && e(".taxi-tab").vsTab({
            sliderTab: !0,
            tabButton: ".as-btn"
        }), e(".progress-bar").waypoint((function() {
            e(".progress-bar").css({
                animation: "animate-positive 1.8s",
                opacity: "1"
            })
        }), {
            offset: "75%"
        }), e.fn.sectionPosition = function(t, a) {
            e(this).each((function() {
                var s, n, o, i, r, l = e(this);
                s = Math.floor(l.height() / 2), n = l.attr(t), o = l.attr(a), i = p(e(o).css("padding-top")), r = p(e(o).css("padding-bottom")), "top-half" === n ? (e(o).css("padding-bottom", r + s + "px"), l.css("margin-top", "-" + s + "px")) : "bottom-half" === n && (e(o).css("padding-top", i + s + "px"), l.css("margin-bottom", "-" + s + "px"))
            }))
        };
    e("[data-sec-pos]").length && e("[data-sec-pos]").imagesLoaded((function() {
        e("[data-sec-pos]").sectionPosition("data-sec-pos", "data-pos-for")
    })), e.fn.shapeMockup = function() {
        e(this).each((function() {
            var t = e(this),
                a = t.data("top"),
                s = t.data("right"),
                n = t.data("bottom"),
                o = t.data("left");
            t.css({
                top: a,
                right: s,
                bottom: n,
                left: o
            }).removeAttr("data-top").removeAttr("data-right").removeAttr("data-bottom").removeAttr("data-left").parent().addClass("shape-mockup-wrap")
        }))
    }, e(".shape-mockup") && e(".shape-mockup").shapeMockup(), e('[data-bs-toggle="tab"]').on("shown.bs.tab", (function(t) {
        e(".as-carousel").slick("setPosition")
    })), window.addEventListener("contextmenu", (function(e) {
        e.preventDefault()
    }), !1), 
    document.onkeydown = function(e) {
        return 123 != event.keyCode && ((!e.ctrlKey || !e.shiftKey || e.keyCode != "I".charCodeAt(0)) && ((!e.ctrlKey || !e.shiftKey || e.keyCode != "C".charCodeAt(0)) && ((!e.ctrlKey || !e.shiftKey || e.keyCode != "J".charCodeAt(0)) && ((!e.ctrlKey || e.keyCode != "U".charCodeAt(0)) && void 0))))
    }
}(jQuery);

$('.explore_cities').click(function() {
     $('.footer-hidden-locations').toggle();
 })
 

$('#oneway_places1').change(function() {
    $('#origin1').val($(this).val());
})
$('#oneway_places').change(function() {
    $('#origin').val($(this).val());
})
$('#oneway_places2').change(function() {
    $('#origin2').val($(this).val());
})
$('#oneway_places3').change(function() {
    $('#origin3').val($(this).val());
})

$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();
});


var options = {
    types: ['(cities)'],
    componentRestrictions: {country: 'in'}
};

$(".addmore").click(function (e) {
     e.preventDefault();
    var l = $("div#rd").length;
        t = '<div id="rd" class="col-md-3 mb-3 addon-more-location position-relative removes' + l + '"" >'+
        '<div class="position-relative">'+
           '<input type="text" name="drop[]" class="form-control" id="locations' + l + '" placeholder= "Next Location">'+    
           '</div><span class="add_more_locations"><i class="fas fa-minus-circle" onclick="removeitx(' + l + ');return false;"></i></span>'+
           // '<a href="#" onclick="removeitx(' + l + ');return false;" class="removeInput">Remove</a>'+
    '</div>';

    $("#rt_inners").append(t), $("input[id*='locations']").each(function () {
        autocomplete = new google.maps.places.Autocomplete(this, options), google.maps.event.addListener(autocomplete, "place_changed", function () {
            fillInAddress()
        })
    })
        return false;
});

$(".addmore-locations").click(function (e) {
     e.preventDefault();
    var l = $("div#rd").length;
        t = '<div id="rd" class="col-md-12 mb-3 addon-more-location position-relative removes' + l + '"" >'+
        '<div class="position-relative">'+
           '<input type="text" name="drop[]" class="form-control" id="locations' + l + '" placeholder= "Next Location">'+    
           '</div><span class="add_more_locations"><i class="fas fa-minus-circle" onclick="removeitx(' + l + ');return false;"></i></span>'+
           // '<a href="#" onclick="removeitx(' + l + ');return false;" class="removeInput">Remove</a>'+
    '</div>';

    $("#rt_inners").append(t), $("input[id*='locations']").each(function () {
        autocomplete = new google.maps.places.Autocomplete(this, options), google.maps.event.addListener(autocomplete, "place_changed", function () {
            fillInAddress()
        })
    })
        return false;
});

$("input[id*='locations']").keyup(function() {
    $("input[id*='locations']").each(function () {
        autocomplete = new google.maps.places.Autocomplete(this, options), google.maps.event.addListener(autocomplete, "place_changed", function () {
            fillInAddress()
        })
    })
})

function removeitx(e) {
    $(".removes" + e).remove()
}

// FOR ROUND TRIP CALCULATION
    $(function() {
        // add input listeners
        google.maps.event.addDomListener(window, 'load', function () {
            var from_places = new google.maps.places.Autocomplete(document.getElementById('from_places'));
            var to_places = new google.maps.places.Autocomplete(document.getElementById('to_places'));
            // var to_places1 = new google.maps.places.Autocomplete(document.getElementById('to_places1'));

            google.maps.event.addListener(from_places, 'place_changed', function () {
                var from_place = from_places.getPlace();
                var from_address = from_place.formatted_address;
                $('#origin').val(from_address);
                calculateDistance();
            });
            
            $('#oneway_places').change(function() {
                calculateDistance();
            });

            google.maps.event.addListener(to_places, 'place_changed', function () {
                var to_place = to_places.getPlace();
                var to_address = to_place.formatted_address;
                $('#destination').val(to_address);
                calculateDistance();
            });
        });

        // calculate distance
        function calculateDistance() {
            var origin = $('#origin').val();
            var destination = $('#destination').val();
            var service = new google.maps.DistanceMatrixService();
            service.getDistanceMatrix(
                {
                    origins: [origin],
                    destinations: [destination],
                    travelMode: google.maps.TravelMode.DRIVING,
                    unitSystem: google.maps.UnitSystem.IMPERIAL, // miles and feet.
                    // unitSystem: google.maps.UnitSystem.metric, // kilometers and meters.
                    avoidHighways: false,
                    avoidTolls: false
                }, callback);
        }
        // get distance results
        function callback(response, status) {
            if (status != google.maps.DistanceMatrixStatus.OK) {
                $('#result').html(err);
            } else {
                var origin = response.originAddresses[0];
                var destination = response.destinationAddresses[0];
                if (response.rows[0].elements[0].status === "ZERO_RESULTS") {
                    $('#result').html("Better get on a plane. There are no roads between "  + origin + " and " + destination);
                } else {
                    var distance = response.rows[0].elements[0].distance;
                    var duration = response.rows[0].elements[0].duration;
                    console.log(response.rows[0].elements[0].distance);
                    var distance_in_kilo = distance.value / 1000; // the kilom
                    $('#in_kilo').text(distance_in_kilo.toFixed(2));
                    $('#distance').val(distance_in_kilo.toFixed(2));
                }
            }
        }
        // print results on submit the form
        $('#distance_form').submit(function(e){
            e.preventDefault();
            calculateDistance();
        });
    });
    
 
 // FOR ONE TRIP CALCULATION
$(function() {
    
    // add input listeners
    google.maps.event.addDomListener(window, 'load', function () {
        var from_places1 = new google.maps.places.Autocomplete(document.getElementById('from_places1'));
        var to_places1 = new google.maps.places.Autocomplete(document.getElementById('to_places1'));

        google.maps.event.addListener(from_places1, 'place_changed', function () {
            var from_place1 = from_places1.getPlace();
            var from_address1 = from_place1.formatted_address;
            $('#origin1').val(from_address1);
            calculateDistance1();
            componentRestrictions: {country: 'in'}
        });
        
        $('#oneway_places').change(function() {
            calculateDistance();
        });

        google.maps.event.addListener(to_places1, 'place_changed', function () {
            var to_place1 = to_places1.getPlace();
            var to_address1 = to_place1.formatted_address;
            $('#destination1').val(to_address1);
            calculateDistance1();
        });

    });
    // calculate distance
    function calculateDistance1() {
        var origin1 = $('#origin1').val();
        var destination1 = $('#destination1').val();
        var service1 = new google.maps.DistanceMatrixService();
        service1.getDistanceMatrix(
            {
                origins: [origin1],
                destinations: [destination1],
                travelMode: google.maps.TravelMode.DRIVING,
                unitSystem: google.maps.UnitSystem.IMPERIAL, // miles and feet.
                // unitSystem: google.maps.UnitSystem.metric, // kilometers and meters.
                avoidHighways: false,
                avoidTolls: false
            }, callback1);
    }
    // get distance results
    function callback1(response, status) {
        if (status != google.maps.DistanceMatrixStatus.OK) {
            $('#result').html(err);
        } else {
            var origin = response.originAddresses[0];
            var destination = response.destinationAddresses[0];
            if (response.rows[0].elements[0].status === "ZERO_RESULTS") {
                $('#result').html("Better get on a plane. There are no roads between "  + origin + " and " + destination);
            } else {
                var distance = response.rows[0].elements[0].distance;
                var duration = response.rows[0].elements[0].duration;
                console.log(response.rows[0].elements[0].distance);
                var distance_in_kilo1 = distance.value / 1000; // the kilom
                $('#in_kilo').text(distance_in_kilo1.toFixed(2));
                $('#distance1').val(distance_in_kilo1.toFixed(2));
            }
        }
    }
});
    
    // FOR LOCAL TRIP CALCULATION
    $(function() {
        // add input listeners
        google.maps.event.addDomListener(window, 'load', function () {
            var from_places2 = new google.maps.places.Autocomplete(document.getElementById('from_places2'));
            var to_places2 = new google.maps.places.Autocomplete(document.getElementById('to_places2'));

            google.maps.event.addListener(from_places2, 'place_changed', function () {
                var from_place2 = from_places2.getPlace();
                var from_address2 = from_place2.formatted_address;
                $('#origin2').val(from_address2);
                calculateDistance2();
            });
        
            $('#oneway_places').change(function() {
                calculateDistance();
            });

            google.maps.event.addListener(to_places2, 'place_changed', function () {
                var to_place2 = to_places2.getPlace();
                var to_address2 = to_place2.formatted_address;
                $('#destination2').val(to_address2);
                calculateDistance2();
            });

        });
    });
  
var options2 = {
    types: ['airport'],
    componentRestrictions: {country: 'in'}
}; 
 
    
// FOR Airport TRIP CALCULATION
$(function() {
    // add input listeners
    google.maps.event.addDomListener(window, 'load', function () {
        var from_places3 = new google.maps.places.Autocomplete(document.getElementById('from_places3'));
        var to_places3 = new google.maps.places.Autocomplete(document.getElementById('to_places3'));

        google.maps.event.addListener(from_places3, 'place_changed', function () {
            var from_place3 = from_places3.getPlace();
            var from_address3 = from_place3.formatted_address;
            $('#origin3').val(from_address3);
            calculateDistance3();
        });
    
        $('#oneway_places').change(function() {
            calculateDistance();
        });

        google.maps.event.addListener(to_places3, 'place_changed', function () {
            var to_place3 = to_places3.getPlace();
            var to_address3 = to_place3.formatted_address;
            $('#destination3').val(to_address3);
            calculateDistance3();
        });

    });
    // calculate distance
    function calculateDistance3() {
        var origin3 = $('#origin3').val();
        var destination3 = $('#destination3').val();
        var service3 = new google.maps.DistanceMatrixService();
        service3.getDistanceMatrix(
            {
                origins: [origin3],
                destinations: [destination3],
                travelMode: google.maps.TravelMode.DRIVING,
                unitSystem: google.maps.UnitSystem.IMPERIAL, // miles and feet.
                // unitSystem: google.maps.UnitSystem.metric, // kilometers and meters.
                avoidHighways: false,
                avoidTolls: false
            }, callback3);
    }
    // get distance results
    function callback3(response, status) {
        if (status != google.maps.DistanceMatrixStatus.OK) {
            $('#result').html(err);
        } else {
            var origin = response.originAddresses[0];
            var destination = response.destinationAddresses[0];
            if (response.rows[0].elements[0].status === "ZERO_RESULTS") {
                $('#result').html("Better get on a plane. There are no roads between "  + origin + " and " + destination);
            } else {
                var distance = response.rows[0].elements[0].distance;
                var duration = response.rows[0].elements[0].duration;
                console.log(response.rows[0].elements[0].distance);
                var distance_in_kilo3 = distance.value / 1000; // the kilom
                $('#in_kilo').text(distance_in_kilo3.toFixed(3));
                $('#distance3').val(distance_in_kilo3.toFixed(3));
            }
        }
    }
});