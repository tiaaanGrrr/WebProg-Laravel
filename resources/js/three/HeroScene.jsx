import { useMemo, useRef, useState } from 'react';
import { Canvas, useFrame, useThree } from '@react-three/fiber';
import { ContactShadows, Environment, Float, Lightformer, PerformanceMonitor, Sparkles } from '@react-three/drei';
import { Bloom, EffectComposer, Vignette } from '@react-three/postprocessing';
import * as THREE from 'three';
import { Censer, Incense, Lantern, Smoke, incenseTips } from './objects.jsx';

/* Kamera mengikuti kursor + sedikit bergeser saat halaman di-scroll */
function CameraRig() {
    const target = useMemo(() => new THREE.Vector3(), []);
    useFrame((state) => {
        const scroll = Math.min(window.scrollY / window.innerHeight, 1);
        target.set(state.pointer.x * 0.8, 0.9 + state.pointer.y * 0.4 - scroll * 0.8, 7.2 + scroll * 1.5);
        state.camera.position.lerp(target, 0.045);
        state.camera.lookAt(0, 0.6 - scroll * 0.4, 0);
    });
    return null;
}

function Altar() {
    const { viewport } = useThree();
    const wide = viewport.aspect > 1.15;
    const censer = useRef();
    const tips = useMemo(() => incenseTips(0.9), []);

    useFrame(({ clock }) => {
        if (censer.current) censer.current.rotation.y = Math.sin(clock.elapsedTime * 0.25) * 0.35;
    });

    return (
        <group position={wide ? [2.5, -1.25, 0] : [0, -2.1, -1]} scale={wide ? 0.82 : 0.75}>
            <group ref={censer}>
                <Censer />
                <Incense baseY={0.9} />
                <Smoke origins={tips} />
            </group>
            <ContactShadows position={[0, -0.72, 0]} opacity={0.65} scale={6} blur={2.6} far={2} color="#000000" />
        </group>
    );
}

function Lanterns() {
    const { viewport } = useThree();
    const wide = viewport.aspect > 1.15;
    return (
        <>
            <Float speed={1.2} rotationIntensity={0.1} floatIntensity={0.6}>
                <Lantern position={wide ? [0.9, 2.7, -3] : [-1.6, 2.8, -3]} scale={0.75} />
            </Float>
            <Float speed={0.9} rotationIntensity={0.1} floatIntensity={0.5}>
                <Lantern position={wide ? [4.9, 2.1, -1.8] : [1.8, 2.9, -2.5]} scale={0.7} speed={0.8} />
            </Float>
            <Float speed={1} rotationIntensity={0.1} floatIntensity={0.8}>
                <Lantern position={[-6.8, 3.4, -6]} scale={0.95} speed={0.6} glow={0.9} />
            </Float>
            <Float speed={1.4} rotationIntensity={0.1} floatIntensity={0.4}>
                <Lantern position={[7.5, 2.8, -6]} scale={0.9} speed={0.7} glow={0.8} />
            </Float>
        </>
    );
}

export default function HeroScene({ onReady, paused = false }) {
    // Mode hemat otomatis: jika FPS turun, resolusi diturunkan & efek bloom dimatikan
    const maxDpr = Math.min(window.devicePixelRatio || 1, 1.75);
    const [dpr, setDpr] = useState(maxDpr);
    const [hq, setHq] = useState(true);

    return (
        <Canvas
            dpr={dpr}
            shadows={hq}
            frameloop={paused ? 'never' : 'always'}
            camera={{ position: [0, 0.9, 7.2], fov: 42 }}
            gl={{ antialias: true, powerPreference: 'high-performance' }}
            eventSource={document.getElementById('hero')}
            eventPrefix="client"
            onCreated={({ gl }) => {
                gl.toneMapping = THREE.ACESFilmicToneMapping;
                gl.toneMappingExposure = 1.05;
                onReady?.();
            }}
        >
            <PerformanceMonitor
                flipflops={3}
                onDecline={() => { setDpr(1); setHq(false); }}
                onIncline={() => setDpr(maxDpr)}
                onFallback={() => { setDpr(0.8); setHq(false); }}
            />
            <color attach="background" args={['#12060a']} />
            <fog attach="fog" args={['#12060a', 9, 20]} />

            <ambientLight intensity={0.25} />
            <spotLight position={[4, 7, 4]} angle={0.45} penumbra={0.8} intensity={60} color="#ffd8a8" castShadow shadow-mapSize={[1024, 1024]} />
            <pointLight position={[-4, 2, 3]} intensity={12} color="#ff4b2b" />

            {/* Lingkungan pantulan logam dibuat dari Lightformer: tidak perlu unduh file HDR */}
            <Environment resolution={256} frames={1}>
                <Lightformer form="rect" intensity={3} color="#ffe3b3" position={[0, 5, -3]} scale={[10, 2, 1]} />
                <Lightformer form="rect" intensity={2} color="#ff5a36" position={[-6, 1, 1]} rotation-y={Math.PI / 2} scale={[4, 6, 1]} />
                <Lightformer form="ring" intensity={2.5} color="#ffcf7a" position={[5, 2, 2]} rotation-y={-Math.PI / 2} scale={3} />
            </Environment>

            <Altar />
            <Lanterns />
            <Sparkles count={90} scale={[14, 7, 6]} position={[0, 1.2, -1]} size={3.2} speed={0.35} opacity={0.9} color="#f3c969" />

            <CameraRig />
            {hq && (
                <EffectComposer multisampling={0}>
                    <Bloom mipmapBlur intensity={1.15} luminanceThreshold={0.55} luminanceSmoothing={0.2} />
                    <Vignette offset={0.25} darkness={0.75} />
                </EffectComposer>
            )}
        </Canvas>
    );
}
