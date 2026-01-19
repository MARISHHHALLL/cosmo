// Loader overlay
// window.onload = function(){
//	setTimeout(() => {
//		document.getElementById("loader-overlay").style.display = "none"
//	}, 1000)
//}

// Sticky navbar color
// if (document.querySelector(".page-template-home")) {
//     window.addEventListener("scroll", function() {
//         const navbar = document.querySelector("header .overlay nav")
//         navbar.classList.toggle("sticky", window.scrollY > 0)
//     })
// }

// Scroll reveal
try {
  AOS.init()
  window.addEventListener("scroll", function () {
    AOS.refresh()
  })
} catch (e) {
  console.warn('Error loading AOS', e)
}

// responsive nav
try {
  const hamburger = document.querySelector('#hamburger')
  const close = document.querySelector('#close')
  const nav = document.querySelector('ul.links')
  const overlay = document.querySelector('#mobile-menu-overlay')

  hamburger.addEventListener('click', function () {
    nav.classList.add('show', 'animate__slideInRight')
    overlay.classList.add('show')
    document.querySelector('body').classList.add('no-scroll')
    document.querySelector('html').classList.add('no-scroll')
  })

  close.addEventListener('click', function () {
    nav.classList.remove('show', 'animate__slideInRight')
    overlay.classList.remove('show')
    document.querySelector('body').classList.remove('no-scroll')
    document.querySelector('html').classList.remove('no-scroll')
  })

  overlay.addEventListener('click', function () {
    nav.classList.remove('show', 'animate__slideInRight')
    overlay.classList.remove('show')
    document.querySelector('body').classList.remove('no-scroll')
    document.querySelector('html').classList.remove('no-scroll')
  })
} catch (e) {
  console.warn('Error loading responsive nav', e)
}

// Light gallery
// try {
//   lightGallery(document.querySelector('#lightgallery'), {
//     download: false,
//     appendSubHtmlTo: null,
//   })
// } catch (e) {
//   console.warn('Error loading lightgallery', e)
// }

// masonry
try {
  new Colcade('.grid', {
    columns: '.grid-col',
    items: '.grid-item'
  })
} catch (e) {
  console.warn('Error loading masonry', e)
}

// Members slider
try {
  new Swiper('.swiper.members', {
    speed: 400,
    spaceBetween: 100,
    effect: "coverflow",
    grabCursor: true,
    centeredSlides: true,
    loop: true,
    coverflowEffect: {
      rotate: 0,
      stretch: 0,
      depth: 300,
      modifier: 1,
      slideShadows: true,
    },
    breakpoints: {
      // when window width is >= 320px
      320: {
        slidesPerView: 1.2,
        spaceBetween: 0,
      },
      // when window width is >= 640px
      640: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      // when window width is >= 992px
      992: {
        slidesPerView: 3,
        spaceBetween: 100,
      },
    }
  })
} catch (e) {
  console.warn('Error loading members slider', e)
}

// Latest posts slider
try {
  new Swiper('.swiper.latest-posts', {
    loop: true,
    centeredSlides: true,
    spaceBetween: 40,
    breakpoints: {
      // when window width is >= 320px
      320: {
        slidesPerView: 1.2,
      },
      // when window width is >= 640px
      640: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      // when window width is >= 992px
      992: {
        slidesPerView: 3,
        spaceBetween: 40,
      },
    }
  })
} catch (e) {
  console.warn('Error loading projects slider', e)
}

// Home references slider
try {
  new Swiper('.swiper.references', {
    loop: true,
    autoplay: {
      delay: 1000
    },
    centeredSlides: true,
    spaceBetween: 40,
    breakpoints: {
      // when window width is >= 320px
      320: {
        slidesPerView: 1.2,
      },
      // when window width is >= 640px
      640: {
        slidesPerView: 3,
        spaceBetween: 20,
      },
      // when window width is >= 992px
      992: {
        slidesPerView: 5,
        spaceBetween: 40,
      },
    }
  })
} catch (e) {
  console.warn('Error loading home references slider', e)
}

// Home projects slider
try {
  new Swiper('.swiper.projects', {
    loop: true,
    slidesPerView: 1,
    autoplay: {
      delay: 3000
    },
    centeredSlides: true,
    spaceBetween: 40,
    // breakpoints: {
    //   // when window width is >= 320px
    //   320: {
    //     slidesPerView: 1.2,
    //   },
    //   // when window width is >= 640px
    //   640: {
    //     slidesPerView: 3,
    //     spaceBetween: 20,
    //   },
    //   // when window width is >= 992px
    //   992: {
    //     slidesPerView: 5,
    //     spaceBetween: 40,
    //   },
    // }
  })
} catch (e) {
  console.warn('Error loading home projects slider', e)
}

// Projects slider
try {
  const projectSliders = document.querySelectorAll('.swiper.project-gallery')
  for (let i = 0; i < projectSliders.length; i++) {
    new Swiper(projectSliders[i], {
      loop: true,
      slidesPerView: 1,
      navigation: {
        nextEl: projectSliders[i].querySelector('.swiper-button-next'),
        prevEl: projectSliders[i].querySelector('.swiper-button-prev'),
      }
    })
  }
} catch (e) {
  console.warn('Error loading projects slider', e)
}

// Project detail slider
try {
  const thumbsSwiper = new Swiper('.swiper.project-detail-thumbs', {
    loop: true,
    slidesPerView: 5,
    watchSlidesProgress: true,
    navigation: {
      enabled: false,
    },
    slideToClickedSlide: true,
    breakpoints: {
      640: {
        slidesPerView: 4,
        spaceBetween: 20,
      },
      992: {
        slidesPerView: 6,
        spaceBetween: 10,
      }
    }
  })

  const mainSwiper = new Swiper('.swiper.project-detail', {
    loop: true,
    slidesPerView: 1,
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    // autoplay: {
    //   delay: 3000
    // },
    thumbs: {
      swiper: thumbsSwiper
    }
  })
} catch (e) {
  console.warn('Error loading projects slider', e)
}

// Hotspot
try {
  document.addEventListener('DOMContentLoaded', function () {
    const hotspots = document.querySelectorAll('.hotspot')

    hotspots.forEach(hotspot => {
      hotspot.addEventListener('click', function (event) {
        const tooltips = document.querySelectorAll('.hotspot-tooltip')
        tooltips.forEach(tooltip => {
          if (tooltip !== this.querySelector('.hotspot-tooltip')) {
            tooltip.style.display = 'none'
          }
        })

        const tooltip = this.querySelector('.hotspot-tooltip')
        if (tooltip.style.display === 'block') {
          tooltip.style.display = 'none'
        } else {
          tooltip.style.display = 'block'
        }
        event.stopPropagation()
      })
    })

    document.addEventListener('click', function (event) {
      if (!event.target.closest('.hotspot')) {
        const tooltips = document.querySelectorAll('.hotspot-tooltip')
        tooltips.forEach(tooltip => {
          tooltip.style.display = 'none'
        })
      }
    })
  })
} catch (e) {
  console.warn('Error loading hotspots', e)
}

// home vslider
try {
  function splitTextIntoSpans(element) {
    // if already split, return the spans
    if (element.querySelector('.letter')) {
      return element.querySelectorAll('.letter');
    }

    const text = element.innerText;
    const letters = text.split('');
    element.innerHTML = letters.map(letter => `<span class="${letter === ' ' ? 'space' : 'letter'}" style="display: inline-block;">${letter}</span>`).join('');
    return element.querySelectorAll('.letter');
  }

  const vslider = document.querySelector('.vslider')
  const vslides = document.querySelectorAll('.vslide')

  gsap.registerPlugin(TextPlugin);
  
  vslider.style.visibility = 'visible'
  const tl = gsap.timeline({ repeat: -1 })
  
  // slide 1
  tl.from(vslides[0], { opacity: 0, x: -100 })
  tl.from(vslides[1], { opacity: 0, x: -100 })
  tl.to(vslides[0], { opacity: 0, x: -100 }, 8)
  tl.to(vslides[1], { opacity: 0, x: -100 })

  // slide 2
  tl.from(vslides[2], { opacity: 0, x: -100 })
  tl.from(vslides[3], { opacity: 0, x: -100 })
  tl.to(vslides[2], { opacity: 0, x: -100 }, 31)
  tl.to(vslides[3], { opacity: 0, x: -100 })

  // slide 3
  tl.from(vslides[4], { opacity: 0, x: -100 })
  tl.from(vslides[5], { opacity: 0, x: -100 }, '<')
  tl.from(vslides[6], { opacity: 0, x: -100 }, '<')

  // scale up the characters
  const vslides4Tl = gsap.timeline({ repeat: -1 })
  splitTextIntoSpans(vslides[4]).forEach(letter => {
    vslides4Tl.to(letter, { scale: 1.2, duration: 0.3 })
    vslides4Tl.to(letter, { scale: 1, duration: 0.3 })
  })

  const vslides6Tl = gsap.timeline({ repeat: -1 })
  splitTextIntoSpans(vslides[6]).forEach(letter => {
    vslides6Tl.to(letter, { scale: 1.2, duration: 0.3 })
    vslides6Tl.to(letter, { scale: 1, duration: 0.3 })
  })

  tl.to(vslides[5], { text: 'Profitable' }, 35)
  tl.to(vslides[5], { text: 'Eye-catching' }, 39)
  tl.to(vslides[5], { text: 'Efficient' }, 43)

  tl.to(vslides[4], { opacity: 0 }, 48)
  tl.to(vslides[5], { opacity: 0 }, '<')
  tl.to(vslides[6], { opacity: 0 }, '<')

  // slide 4
  tl.from(vslides[7], { opacity: 0, x: -100 })
  tl.to(vslides[7], { opacity: 0, x: -100 }, 51)

  // slide 5
  tl.from(vslides[8], { opacity: 0, x: -100 })
  tl.from(vslides[9], { opacity: 0, x: -100 })
  tl.to(vslides[8], { opacity: 0, x: -100 }, 56)
  tl.to(vslides[9], { opacity: 0, x: -100 })

  // slide 6
  tl.from(vslides[10], { opacity: 0, x: -100 })
  tl.from(vslides[11], { opacity: 0, x: -100 })

  tl.from(vslides[11].querySelector('span'), { text: 'Interior designers' }, 59)
  tl.from(vslides[11].querySelector('span'), { text: 'Project managers' }, 60)
  tl.from(vslides[11].querySelector('span'), { text: '3D artists' }, 62)
  tl.from(vslides[11].querySelector('span'), { text: 'Marketers' }, 63)
  tl.from(vslides[11].querySelector('span'), { text: 'Site managers' }, 65)
  tl.from(vslides[11].querySelector('span'), { text: 'Artisans' }, 66)

  tl.to(vslides[10], { opacity: 0, x: -100 }, 67)
  tl.to(vslides[11], { opacity: 0, x: -100 })

  // slide 7
  tl.from(vslides[12], { opacity: 0, x: -100 })
  tl.from(vslides[13], { opacity: 0, x: -100 })
  tl.to(vslides[12], { opacity: 0, x: -100 }, 76)
  tl.to(vslides[13], { opacity: 0, x: -100 })
  } catch (error) {
  console.error('Error loading the video:', error)
}