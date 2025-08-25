jQuery(document).ready(function ($$) {
  $(".menu-toggle").click(function () {
    $("body").addClass("toggle");
    $(".closed-menu").click(function () {
      $("body").removeClass("toggle");
    });
  });

  // $(".site-nav li a").click(function(){
  //   $(this).addClass("active").parent().siblings().find("a").removeClass("active")
  // });




  // Get the current page URL
  var currentUrl = window.location.href;

  // Loop through each navigation link
  $('.site-nav li a').each(function () {
    // Check if the href of the link matches part of the current URL
    if (currentUrl.indexOf($(this).attr('href')) !== -1) {
      // Add active class to the matching link
      $(this).addClass('active');
    } else {
      // Remove active class from non-matching links
      $(this).removeClass('active');
    }
  });

  // Handle click event to switch active class
  $(".site-nav li a").click(function () {
    $(this).addClass("active").parent().siblings().find("a").removeClass("active");
  });
});


//Calendar

// const CalContainer = document.querySelector('.calender-container'); 
// const imageBefore = document.querySelector('.image-before');
// const slider = document.querySelector('.slider');
// const sliderButton = document.querySelector('.slider-button');
// const dragExample = document.querySelector('.drag-exmaple'); // Select the drag example element
// let value = 0;

// slider.addEventListener('input', (e) => {
//   value = e.target.value < 10 ? 10 : e.target.value > 74 ? 74 : e.target.value;
//   console.log(value);
// 	 value2 = e.target.value;

//   // Set custom property for positioning
//   CalContainer.style.setProperty('--position', `${value}%`);

//   // Map the slider value to opacity (0 to 1)
//   const opacityValue = value / 100;
//   imageBefore.style.opacity = opacityValue - 0.1;

// 	// Check if the position is at or below 10%
// 	if (value <= 10) {
//     // Remove any inline styles for dragExample (reset to default CSS)
//     dragExample.style.removeProperty('opacity');
//   } else if (value == 74) {
//     // Set opacity to 1 when value is 74% or greater
//     dragExample.style.opacity = 0;
//   } else {
//     // Otherwise, map the opacity based on the slider value
//     const opacityValue2 = value2 / 100;
//     dragExample.style.opacity = Math.max(0, 1 - opacityValue2); // Ensures opacity goes to 0 at max
//   }	

//   const rotationValue = (value / 100) * 360;
//   slider.style.setProperty('--rotate', `${rotationValue}deg`);

//   // Rotate the slider button with jQuery
//   $('.slider-button').css('transform', `rotate(${value / 3}deg) translate(-50%, -50%)`);

// });


// CalContainer.addEventListener('mouseover', () => {
//   if (value <= 45) {
//     sliderButton.style.transform = `rotate(6deg) translate(-50%, -50%)`; // Rotate by 6 degrees
//   }
//   else {
//     sliderButton.style.transform = `rotate(${value / 3}deg) translate(-50%, -50%)`; // Rotate by 6 degrees
//   }
// });

// CalContainer.addEventListener('mouseout', () => {
//   sliderButton.style.transform = `rotate(${value / 3}deg) translate(-50%, -50%)`; 
//   // Reset rotation when hover is removed
// });



// Calendar

const CalContainer = document.querySelector('.calender-container');
const imageBefore = document.querySelector('.image-before');
const slider = document.querySelector('.slider');
const sliderButton = document.querySelector('.slider-button');
const dragExample = document.querySelector('.drag-exmaple'); // Select the drag example element
const beforeText = document.querySelector('.before-text');
const afterText = document.querySelector('.after-text');
let value = 0;
let isAtMaxValue = false; // Track if the slider is currently at the maximum value

// Reusable function for handling slider and drag example functionality
function updateSliderFunctionality(e) {
  value = e.target.value < 10 ? 10 : e.target.value > 74 ? 74 : e.target.value;
  // Set custom property for positioning
  CalContainer.style.setProperty('--position', `${value}%`);
  // Map the slider value to opacity (0 to 1)
  const opacityValue = value / 100;
  imageBefore.style.opacity = opacityValue - 0.1;

  // Check if the position is at or below 10%
  if (value <= 10) {
    // Remove any inline styles for dragExample (reset to default CSS)
    dragExample.style.removeProperty('opacity');
    afterText.style.display = 'none';
    beforeText.style.display = 'block';
  } else if (value == 74) {
    // Set opacity to 0 when value is 74% or greater
    dragExample.style.opacity = 0;
    beforeText.style.display = 'none';
    afterText.style.display = 'block';
  } else {
    // Otherwise, map the opacity based on the slider value
    const opacityValue2 = value / 100;
    dragExample.style.opacity = Math.max(0, 1 - opacityValue2); // Ensures opacity goes to 0 at max
  }

  const rotationValue = (value / 100) * 360;
  slider.style.setProperty('--rotate', `${rotationValue}deg`);

  // Rotate the slider button with jQuery
  $('.slider-button').css('transform', `rotate(${value / 3}deg) translate(-50%, -50%)`);

}


// jQuery click event for '.drag-exmaple' to move the slider to 74 or 16
$('.drag-exmaple').click(function () {
  const maxValue = isAtMaxValue ? 10 : 74; // Toggle between 16 and 74

  // Set the slider value to the maximum or minimum based on the state
  slider.value = maxValue;

  // Create and dispatch an 'input' event to trigger the functionality
  const simulatedEvent = new Event('input', {
    bubbles: true,
    cancelable: true,
  });

  // Call the update function directly to apply the slider functionality
  updateSliderFunctionality({
    target: slider
  });

  // Toggle the state
  isAtMaxValue = !isAtMaxValue; // Switch the state
});

// Optional: disable the input event listener for the slider if it exists
slider.removeEventListener('input', updateSliderFunctionality);

CalContainer.addEventListener('mouseover', () => {
  if (value <= 10) {
    sliderButton.style.transform = `rotate(6deg) translate(-50%, -50%)`; // Rotate by 6 degrees
  }
  else {
    sliderButton.style.transform = `rotate(${value / 3}deg) translate(-50%, -50%)`; // Rotate by 6 degrees
  }
});

CalContainer.addEventListener('mouseout', () => {
  if (value == 74) {
    sliderButton.style.transform = `rotate(${value / 3}deg) translate(-50%, -50%)`;
  }
  else {
    sliderButton.style.transform = `rotate(3deg) translate(-50%, -50%)`;
  }
  // sliderButton.style.transform = `rotate(3deg) translate(-50%, -50%)`; 
  // sliderButton.style.transform = `rotate(${value / 3}deg) translate(-50%, -50%)`; 
  // Reset rotation when hover is removed
});

var amountScrolled = 200;
var amountScrolledNav = 25;

$(window).scroll(function () {
  if ($(window).scrollTop() > amountScrolled) {
    $('button.back-to-top').addClass('show');
  } else {
    $('button.back-to-top').removeClass('show');
  }
});

$('button.back-to-top').click(function () {
  $('html, body').animate({
    scrollTop: 0
  }, 800);
  return false;
});



// // <---------How its work------>

// let currentIndex = 0; // Track the current hovered card
// const cards = document.querySelectorAll('.how-card');
// const totalCards = cards.length;
// let isHoveringSection = false; // Track if the section is visible

// // Intersection Observer to detect when the section is visible
// const observer = new IntersectionObserver((entries) => {
//   entries.forEach(entry => {
//     if (entry.isIntersecting) {
//       isHoveringSection = true; // Set the state when section is visible
//     } else {
//       isHoveringSection = false; // Reset the state when section is not visible
//     //   currentIndex = 0; // Reset the index
//       updateHoverEffect(); // Clear hover effect
//     }
//   });
// });

// // Observe the section
// const section = document.getElementById('how-card-id');
// observer.observe(section);

// // Prevent default scroll behavior when section is visible
// window.addEventListener('wheel', (event) => {
//   if (!isHoveringSection) return; // Only proceed if section is visible
//   event.preventDefault(); // Prevent default scroll

//   // Scroll direction
//   if (event.deltaY > 0) {
//     // Scroll down
//     if (currentIndex < totalCards - 1) {
//       currentIndex++;
//     }
//   } else {
//     // Scroll up
//     if (currentIndex > 0) {
//       currentIndex--;
//     }
//   }

//   // Update the hover effect
//   updateHoverEffect();
// });

// // Function to update the hover effect
// function updateHoverEffect() {
//   cards.forEach(card => card.classList.remove('hovered')); // Remove hover from all cards

//   // Add hover effect to all cards up to the current index
//   for (let i = 0; i <= currentIndex; i++) {
//     cards[i].classList.add('hovered'); // Add hover to the current and previous cards
//   }
// }

// // Initially apply hover to the first card
// updateHoverEffect();


//2nd for scroll (-----How it work------)
// let currentIndex = 0; // Track the current hovered card
// const cards = document.querySelectorAll('.how-card');
// const totalCards = cards.length;
// let isHoveringSection = false; // Track if the section is visible
// let scrollCount = 0; // Track the number of scrolls

// // Intersection Observer to detect when the section is visible
// const observer = new IntersectionObserver((entries) => {
//   entries.forEach(entry => {
//     isHoveringSection = entry.isIntersecting; // Update visibility state
//     if (!isHoveringSection) {
//       currentIndex = 0; // Reset the index if section is not visible
//       updateHoverEffect(); // Clear hover effect
//     }
//   });
// });

// // Observe the section
// const section = document.getElementById('how-card-id');
// observer.observe(section);

// // Prevent default scroll behavior when section is visible
// window.addEventListener('wheel', (event) => {
//   if (!isHoveringSection) return; // Only proceed if section is visible
//   event.preventDefault(); // Prevent default scroll

//   // Count scroll direction
//   scrollCount++;

//   // Every two scrolls update the current index
//   if (scrollCount >= 2) {
//     if (event.deltaY > 0) {
//       // Scroll down
//       if (currentIndex < totalCards - 1) {
//         currentIndex++;
//       }
//     } else {
//       // Scroll up
//       if (currentIndex > 0) {
//         currentIndex--;
//       }
//     }
//     scrollCount = 0; // Reset scroll count after updating index
//     updateHoverEffect(); // Update the hover effect
//   }
// });

// // Function to update the hover effect
// function updateHoverEffect() {
//   cards.forEach(card => card.classList.remove('hovered')); // Remove hover from all cards

//   // Add hover effect to all cards up to the current index
//   for (let i = 0; i <= currentIndex; i++) {
//     cards[i].classList.add('hovered'); // Add hover to the current and previous cards
//   }
// }

// // Initially apply hover to the first card
// updateHoverEffect();



//verses section 


// Homepage animation-vs

window.scrollTo(0, 0);
jQuery(document).ready(function () {
  function vsScrollAnimation() {
    gsap.r
    gsap.registerPlugin(ScrollTrigger);

    const vsElements = document.querySelectorAll('.vs_animation');
    const section = document.querySelector('.comparison-content');
    const coverLine = document.querySelector('.cover-line');

    let coverLineHeight = 800;
    coverLine.style.height = `${coverLineHeight}px`;

    vsElements.forEach((element, index) => {
      const startY = index * 100;
      const endY = startY + 100;

      ScrollTrigger.create({
        trigger: section,
        start: () => `${startY}px center`,
        end: () => `${endY}px center`,
        onEnter: () => {
          vsElements.forEach(v => v.classList.remove('vault'));
          element.classList.add('vault');

          if (coverLineHeight > 0) {
            coverLineHeight -= 87;
            gsap.to(coverLine, {
              height: coverLineHeight,
              duration: 0.5
            });
          }
        },
        onLeaveBack: () => {
          vsElements.forEach(v => v.classList.remove('vault'));
          if (index > 0) {
            vsElements[index - 1].classList.add('vault');

            if (vsElements.length == index) {
              coverLineHeight = 87;
              gsap.to(coverLine, {
                height: coverLineHeight,
                duration: 0.5
              });
            } else {
              if (coverLineHeight < 800) {
                coverLineHeight += 87;
                gsap.to(coverLine, {
                  height: coverLineHeight,
                  duration: 0.5
                });
              }
            }

          } else {
            coverLineHeight = 800;
            gsap.to(coverLine, {
              height: coverLineHeight,
              duration: 0.5
            });
          }
        }
      });

    });

    lastElement = vsElements.length * 100;
    ScrollTrigger.create({
      trigger: section,
      start: () => `${lastElement} center`,
      end: () => `${lastElement + 100}px bottom`,
      onEnter: () => {
        if (coverLineHeight < 110) {
          coverLineHeight = 0;
          gsap.to(coverLine, {
            height: coverLineHeight,
            duration: 0.5
          });
        }
      },
      onLeaveBack: () => {
        if (coverLineHeight == 0) {
          coverLineHeight = 104;
          gsap.to(coverLine, {
            height: coverLineHeight,
            duration: 0.5
          });
        }
      }
    });
  }

  setTimeout(function () {
    vsScrollAnimation()
  }, 500);
})



jQuery(document).ready(function($) {
  let steps = $('.how-it_works .how-card');
  let currentStep = 0;
  let animationInProgress = false;
  let lastScrollTop = 0;

  // Detect scroll to center of section
  $(window).on('scroll', function() {
      // const section = $('#how-it_works');
      const section = $('.how-it_works .container');
      const sectionTop = section.offset().top;
      const sectionHeight = section.outerHeight();
      const scrollPosition = $(window).scrollTop();
      const windowHeight = $(window).height();
      const isScrollingDown = scrollPosition > lastScrollTop;

      // Update last scroll position
      lastScrollTop = scrollPosition;

      // Check if section is in the center of the viewport
      if (scrollPosition + windowHeight / 2 >= sectionTop && scrollPosition + windowHeight / 2 <= sectionTop + sectionHeight) {
          // Lock scrolling
          $('html, body').css('overflow', 'hidden');

          if (!animationInProgress) {
              animationInProgress = true;

              if (isScrollingDown) {
                  addHoverClass();
              } else {
                  removeHoverClass();
              }
          }
      }
  });

  function addHoverClass() {
      if (currentStep < steps.length) {
          $(steps[currentStep]).addClass('hovered');
          currentStep++;

          // Set a delay for each step
          setTimeout(addHoverClass, 500); // Adjust 500ms as needed for timing
      } else {
          // Unlock scrolling once all steps are hovered
          $('html, body').css('overflow', 'auto');
          animationInProgress = false;
      }
  }

  function removeHoverClass() {
      if (currentStep > 0) {
          currentStep--;
          $(steps[currentStep]).removeClass('hovered');

          // Set a delay for each step in reverse
          setTimeout(removeHoverClass, 500); // Adjust 500ms as needed for timing
      } else {
          // Unlock scrolling once all steps are unhovered
          $('html, body').css('overflow', 'auto');
          animationInProgress = false;
      }
  }
});




