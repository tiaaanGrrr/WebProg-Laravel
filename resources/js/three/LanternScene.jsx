import { Canvas, useFrame } from '@react-three/fiber';
import { Environment, Float, Lightformer, PerformanceMonitor, Sparkles } from '@react-three/drei';
import { Bloom, EffectComposer } from '@react-three/postprocessing';
import { useRef, useState } from 'react';
import { Lantern } from './objects.jsx';

function Rig() {
    const group = useRef();
    useFrame((state) => {
        if (!group.current) return;
        group.current.rotation.y += (state.pointer.x * 0.5 - group.current.rotation.y) * 0.05;
        group.current.rotation.x += (-state.pointer.y * 0.2 - group.current.rotation.x) * 0.05;
    });
    return (
        <group ref={group}>
            <Float speed={1.4} floatIntensity={0.8}>
                <Lantern position={[0, -0.1, 0]} scale={1.55} swing={0.12} glow={1.4} />
            </Float>
            <Float speed={1} floatIntensity={0.6}>
                <Lantern position={[-1.9, 0.6, -1.5]} scale={0.8} speed={0.8} />
            </Float>
            <Float speed={1.2} floatIntensity={0.6}>
                <Lantern position={[1.9, 0.9, -1.8]} scale={0.7} speed={0.9} />
            </Float>
        </group>
    );
}

export default function LanternScene({ paused = false, onReady }) {
    const [hq, setHq] = useState(true);
    return (
        <Canvas
            dpr={hq ? [1, 1.5] : 0.9}
            frameloop={paused ? 'never' : 'always'}
            camera={{ position: [0, 0, 5.2], fov: 40 }}
            gl={{ alpha: true, antialias: true }}
            onCreated={() => onReady?.()}
        >
            <PerformanceMonitor onDecline={() => setHq(false)} />
            <ambientLight intensity={0.4} />
            <pointLight position={[3, 3, 4]} intensity={20} color="#ffd29a" />
            <Environment resolution={128} frames={1}>
                <Lightformer form="rect" intensity={3} color="#ffe3b3" position={[0, 4, -2]} scale={[8, 2, 1]} />
            </Environment>
            <Rig />
            <Sparkles count={50} scale={[6, 4, 3]} size={3} speed={0.4} color="#ffd27a" />
            {hq && (
                <EffectComposer multisampling={0}>
                    <Bloom mipmapBlur intensity={1.2} luminanceThreshold={0.5} />
                </EffectComposer>
            )}
        </Canvas>
    );
}
