
/* =====================================
   STUDIROOM - MOTION ANIMATIONS
===================================== */

import { animate, inView, hover } from
    "https://cdn.jsdelivr.net/npm/motion@15.0.1/+esm";


// =====================================
// 1. CARD ENTRANCE ANIMATION
// =====================================

// Pilih card yang akan dianimasikan
inView(
    ".feature-card, .featured-card, .space-card",
    (element) => {

        animate(
            element,
            {
                opacity: [0, 1],
                y: [28, 0]
            },
            {
                duration: 0.65,
                ease: "easeOut"
            }
        );
    },
    {
        amount: 0.15
    }
);


// =====================================
// 2. CARD HOVER ANIMATION
// =====================================

hover(
    ".feature-card, .featured-card, .space-card",
    (element) => {

        // Ketika kursor diarahkan ke card
        animate(
            element,
            {
                y: -6,
                scale: 1.015
            },
            {
                duration: 0.25,
                ease: "easeOut"
            }
        );

        // Ketika kursor meninggalkan card
        return () => {

            animate(
                element,
                {
                    y: 0,
                    scale: 1
                },
                {
                    duration: 0.3,
                    ease: "easeOut"
                }
            );
        };
    }
);
