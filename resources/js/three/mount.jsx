/*
 * "Pulau" React: hanya bagian 3D yang memakai React.
 * Seluruh halaman lain tetap Blade + Bootstrap biasa.
 *
 * Pemakaian di Blade:  <div data-three="hero"></div>  atau  <div data-three="lantern"></div>
 */
import { StrictMode, useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import HeroScene from './HeroScene.jsx';
import LanternScene from './LanternScene.jsx';
import AltarScene from './AltarScene.jsx';

const scenes = { hero: HeroScene, lantern: LanternScene, altar: AltarScene };

function Island({ name, element }) {
    const Scene = scenes[name];
    const [visible, setVisible] = useState(true);

    // Hentikan render saat kanvas tidak terlihat supaya laptop tidak panas
    useEffect(() => {
        const io = new IntersectionObserver(([entry]) => setVisible(entry.isIntersecting), { rootMargin: '120px' });
        io.observe(element);
        const onVisibility = () => setVisible(!document.hidden && element.getBoundingClientRect().bottom > 0);
        document.addEventListener('visibilitychange', onVisibility);
        return () => { io.disconnect(); document.removeEventListener('visibilitychange', onVisibility); };
    }, [element]);

    return <Scene paused={!visible} onReady={() => element.classList.add('is-ready')} />;
}

export function mountThree() {
    document.querySelectorAll('[data-three]').forEach((element) => {
        const name = element.dataset.three;
        if (!scenes[name] || element.dataset.mounted) return;
        element.dataset.mounted = '1';
        createRoot(element).render(
            <StrictMode>
                <Island name={name} element={element} />
            </StrictMode>,
        );
    });
}
