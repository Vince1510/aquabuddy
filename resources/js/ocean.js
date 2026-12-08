(() => {
    const ocean = document.querySelector("[data-ocean]");
    const randomBetween = (min, max) => Math.random() * (max - min) + min;
    const animals = Array.from(
        ocean.querySelectorAll("[data-animal]"),
        (element) => ({
            element,
            x: 0,
            y: 0,
            width: 0,
            height: 0,
            velocityX: randomBetween(50, 150) * (Math.random() < 0.5 ? -1 : 1),
            velocityY: randomBetween(20, 70) * (Math.random() < 0.5 ? -1 : 1),
            startX: Math.random(),
            startY: Math.random() * 0.75,
        }),
    );
    if (animals.length === 0) {
        return;
    }

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;
    let frame = null;
    let previousTime = 0;

    const draw = (animal) => {
        const direction = animal.velocityX < 0 ? -1 : 1;
        animal.element.style.transform = `translate3d(${animal.x}px, ${animal.y}px, 0) scaleX(${direction})`;
    };

    const resize = () => {
        animals.forEach((animal) => {
            animal.width = animal.element.offsetWidth;
            animal.height = animal.element.offsetHeight;
            animal.x = Math.min(
                animal.x,
                Math.max(0, ocean.clientWidth - animal.width),
            );
            animal.y = Math.min(
                animal.y,
                Math.max(0, ocean.clientHeight - animal.height),
            );
            draw(animal);
        });
    };

    const animate = (time) => {
        frame = null;
        if (reducedMotion || document.hidden) {
            return;
        }

        const elapsed = previousTime
            ? Math.min((time - previousTime) / 1000, 0.05)
            : 0;
        previousTime = time;
        animals.forEach((animal) => {
            const maxX = Math.max(0, ocean.clientWidth - animal.width);
            const maxY = Math.max(0, ocean.clientHeight - animal.height);
            animal.x += animal.velocityX * elapsed;
            animal.y += animal.velocityY * elapsed;

            if (animal.x < 0 || animal.x > maxX) {
                animal.velocityX *= -1;
                animal.x = Math.max(0, Math.min(animal.x, maxX));
            }
            if (animal.y < 0 || animal.y > maxY) {
                animal.velocityY *= -1;
                animal.y = Math.max(0, Math.min(animal.y, maxY));
            }
            draw(animal);
        });
        frame = window.requestAnimationFrame(animate);
    };

    const start = () => {
        if (!reducedMotion && !document.hidden && frame === null) {
            previousTime = 0;
            frame = window.requestAnimationFrame(animate);
        }
    };

    animals.forEach((animal) => {
        animal.x = Math.max(
            0,
            (ocean.clientWidth - animal.element.offsetWidth) *
                animal.startX,
        );
        animal.y = Math.max(
            0,
            (ocean.clientHeight - animal.element.offsetHeight) *
                animal.startY,
        );
        draw(animal);
        animal.element.addEventListener("load", resize, { once: true });
    });

    resize();
    start();

    window.addEventListener("resize", resize, { passive: true });
    document.addEventListener("visibilitychange", () => {
        if (document.hidden && frame !== null) {
            window.cancelAnimationFrame(frame);
            frame = null;
        } else {
            start();
        }
    });
})();
