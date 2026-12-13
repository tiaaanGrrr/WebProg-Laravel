/*
 * Objek 3D prosedural (tanpa file model eksternal):
 * - Censer  : hiolo / tempat dupa kuningan berkaki tiga
 * - Incense : batang hio dengan bara menyala
 * - Smoke   : asap dupa dari partikel shader
 * - Lantern : lentera merah (teng lung) yang berayun
 */
import { useMemo, useRef } from 'react';
import { useFrame } from '@react-three/fiber';
import * as THREE from 'three';

export const GOLD = '#c9973f';
export const CRIMSON = '#a3141b';

/* ---------- Hiolo kuningan ---------- */
export function Censer(props) {
    const bowlProfile = useMemo(() => {
        const pts = [
            [0.0, 0.0], [0.45, 0.02], [0.78, 0.12], [0.96, 0.34], [1.04, 0.62],
            [1.02, 0.82], [0.98, 0.9], [1.1, 0.95], [1.12, 1.02], [1.0, 1.04], [0.94, 1.0],
        ];
        return pts.map(([x, y]) => new THREE.Vector2(x, y));
    }, []);

    const metal = (
        <meshStandardMaterial color={GOLD} metalness={1} roughness={0.26} envMapIntensity={1.4} />
    );

    return (
        <group {...props}>
            {/* Mangkuk */}
            <mesh castShadow receiveShadow>
                <latheGeometry args={[bowlProfile, 96]} />
                {metal}
            </mesh>
            {/* Abu dupa di dalam */}
            <mesh position={[0, 0.9, 0]} rotation={[-Math.PI / 2, 0, 0]}>
                <circleGeometry args={[0.97, 64]} />
                <meshStandardMaterial color="#3b2a22" roughness={1} />
            </mesh>
            {/* Sabuk ornamen */}
            {[0.42, 0.7].map((y) => (
                <mesh key={y} position={[0, y, 0]} rotation={[Math.PI / 2, 0, 0]}>
                    <torusGeometry args={[y === 0.42 ? 1.0 : 1.045, 0.025, 12, 96]} />
                    <meshStandardMaterial color="#e8c56f" metalness={1} roughness={0.18} />
                </mesh>
            ))}
            {/* Medali merah */}
            {[0, Math.PI].map((r) => (
                <group key={r} rotation={[0, r, 0]}>
                    <mesh position={[0, 0.56, 1.03]} rotation={[0.12, 0, 0]}>
                        <cylinderGeometry args={[0.16, 0.16, 0.03, 48]} />
                        <meshStandardMaterial color={CRIMSON} roughness={0.35} metalness={0.3} />
                    </mesh>
                    <mesh position={[0, 0.56, 1.05]} rotation={[Math.PI / 2 + 0.12, 0, 0]}>
                        <torusGeometry args={[0.16, 0.018, 12, 48]} />
                        <meshStandardMaterial color="#e8c56f" metalness={1} roughness={0.2} />
                    </mesh>
                </group>
            ))}
            {/* Telinga / pegangan */}
            {[-1, 1].map((s) => (
                <mesh key={s} position={[s * 0.78, 1.02, 0]} castShadow>
                    <torusGeometry args={[0.22, 0.055, 16, 48, Math.PI]} />
                    {metal}
                </mesh>
            ))}
            {/* Tiga kaki */}
            {[0, 1, 2].map((i) => {
                const a = (i / 3) * Math.PI * 2 + Math.PI / 6;
                return (
                    <group key={i} position={[Math.cos(a) * 0.62, -0.32, Math.sin(a) * 0.62]} rotation={[Math.sin(a) * 0.18, 0, -Math.cos(a) * 0.18]}>
                        <mesh castShadow>
                            <cylinderGeometry args={[0.1, 0.06, 0.7, 24]} />
                            {metal}
                        </mesh>
                        <mesh position={[0, -0.36, 0]}>
                            <sphereGeometry args={[0.09, 24, 16]} />
                            {metal}
                        </mesh>
                    </group>
                );
            })}
        </group>
    );
}

/* ---------- Batang hio + bara ---------- */
export const INCENSE = [
    { x: -0.32, z: 0.05, tilt: 0.16, len: 2.5 },
    { x: 0.0, z: -0.08, tilt: 0.0, len: 2.75 },
    { x: 0.32, z: 0.06, tilt: -0.16, len: 2.5 },
];

// Hitung posisi ujung hio (dalam ruang lokal hiolo) untuk sumber asap
export function incenseTips(baseY = 0.9) {
    return INCENSE.map(({ x, z, tilt, len }) => new THREE.Vector3(x - Math.sin(tilt) * len, baseY + Math.cos(tilt) * len, z));
}

export function Incense({ baseY = 0.9, stickColor = '#6b4430' }) {
    const embers = useRef([]);
    useFrame(({ clock }) => {
        const t = clock.elapsedTime;
        embers.current.forEach((m, i) => {
            if (!m) return;
            m.material.emissiveIntensity = 5 + Math.sin(t * 7 + i * 2) * 1.2 + Math.sin(t * 13 + i) * 0.6;
        });
    });

    return INCENSE.map(({ x, z, tilt, len }, i) => (
        <group key={i} position={[x, baseY, z]} rotation={[0, 0, tilt]}>
            {/* gagang merah */}
            <mesh position={[0, 0.35, 0]}>
                <cylinderGeometry args={[0.022, 0.022, 0.7, 10]} />
                <meshStandardMaterial color="#b3191f" roughness={0.6} />
            </mesh>
            {/* badan dupa */}
            <mesh position={[0, 0.7 + (len - 0.7) / 2, 0]}>
                <cylinderGeometry args={[0.03, 0.03, len - 0.7, 10]} />
                <meshStandardMaterial color={stickColor} roughness={0.9} />
            </mesh>
            {/* bara */}
            <mesh ref={(m) => (embers.current[i] = m)} position={[0, len, 0]}>
                <sphereGeometry args={[0.04, 16, 12]} />
                <meshStandardMaterial color="#ff7a2f" emissive="#ff5a1a" emissiveIntensity={5} toneMapped={false} />
            </mesh>
            <pointLight position={[0, len + 0.05, 0]} color="#ff8a3d" intensity={0.6} distance={2.2} />
        </group>
    ));
}

/* ---------- Asap dupa (shader partikel) ---------- */
const smokeVertex = /* glsl */ `
uniform float uTime;
uniform float uPixelRatio;
attribute vec3 aOrigin;
attribute float aSeed;
varying float vAlpha;
void main() {
    float life = 7.0;
    float t = fract((uTime + aSeed * life) / life);
    vec3 p = aOrigin;
    float h = t * 3.6;
    p.y += h;
    p.x += sin(h * 2.1 + uTime * 0.7 + aSeed * 6.283) * 0.28 * t + sin(h * 6.0 + aSeed * 30.0) * 0.04 + t * t * 0.55;
    p.z += cos(h * 1.6 + aSeed * 12.0) * 0.2 * t;
    vec4 mv = modelViewMatrix * vec4(p, 1.0);
    gl_Position = projectionMatrix * mv;
    gl_PointSize = (40.0 + 320.0 * t) * uPixelRatio / -mv.z;
    vAlpha = smoothstep(0.0, 0.08, t) * pow(1.0 - t, 1.5) * 0.13;
}`;

const smokeFragment = /* glsl */ `
varying float vAlpha;
void main() {
    float d = length(gl_PointCoord - 0.5);
    float a = smoothstep(0.5, 0.0, d);
    gl_FragColor = vec4(0.93, 0.9, 0.86, a * a * vAlpha);
}`;

export function Smoke({ origins, perSource = 320 }) {
    const material = useRef();
    const geometry = useMemo(() => {
        const count = origins.length * perSource;
        const pos = new Float32Array(count * 3);
        const org = new Float32Array(count * 3);
        const seed = new Float32Array(count);
        for (let i = 0; i < count; i++) {
            const o = origins[i % origins.length];
            org.set([o.x, o.y, o.z], i * 3);
            pos.set([o.x, o.y, o.z], i * 3);
            seed[i] = Math.random();
        }
        const g = new THREE.BufferGeometry();
        g.setAttribute('position', new THREE.BufferAttribute(pos, 3));
        g.setAttribute('aOrigin', new THREE.BufferAttribute(org, 3));
        g.setAttribute('aSeed', new THREE.BufferAttribute(seed, 1));
        g.boundingSphere = new THREE.Sphere(new THREE.Vector3(0, 3, 0), 8);
        return g;
    }, [origins, perSource]);

    const uniforms = useMemo(() => ({ uTime: { value: 0 }, uPixelRatio: { value: Math.min(window.devicePixelRatio, 2) } }), []);
    useFrame((_, delta) => { if (material.current) material.current.uniforms.uTime.value += delta; });

    return (
        <points geometry={geometry} frustumCulled={false}>
            <shaderMaterial ref={material} vertexShader={smokeVertex} fragmentShader={smokeFragment} uniforms={uniforms} transparent depthWrite={false} />
        </points>
    );
}

/* ---------- Lentera merah ---------- */
export function Lantern({ scale = 1, swing = 0.08, speed = 1, glow = 1.2, ...props }) {
    const group = useRef();
    const offset = useMemo(() => Math.random() * 10, []);
    const body = useMemo(() => {
        const pts = [];
        for (let i = 0; i <= 24; i++) {
            const a = -Math.PI / 2 + (i / 24) * Math.PI;
            pts.push(new THREE.Vector2(Math.max(0.001, Math.cos(a) * 0.62), Math.sin(a) * 0.5));
        }
        return pts;
    }, []);

    useFrame(({ clock }) => {
        if (!group.current) return;
        const t = clock.elapsedTime * speed + offset;
        group.current.rotation.z = Math.sin(t) * swing;
        group.current.rotation.y = t * 0.15;
    });

    return (
        <group {...props} scale={scale}>
            <group ref={group}>
                {/* tali */}
                <mesh position={[0, 2.1, 0]}>
                    <cylinderGeometry args={[0.008, 0.008, 3.4, 6]} />
                    <meshStandardMaterial color="#3a1c12" />
                </mesh>
                {/* badan */}
                <mesh>
                    <latheGeometry args={[body, 48]} />
                    <meshStandardMaterial color="#d01c22" emissive="#ff3a14" emissiveIntensity={glow} roughness={0.55} side={THREE.DoubleSide} />
                </mesh>
                {/* rusuk */}
                {Array.from({ length: 6 }).map((_, i) => (
                    <mesh key={i} rotation={[0, (i / 6) * Math.PI, 0]} scale={[0.625, 0.505, 0.625]}>
                        <torusGeometry args={[1, 0.018, 8, 64]} />
                        <meshStandardMaterial color="#7d0d12" roughness={0.7} />
                    </mesh>
                ))}
                {/* tutup emas */}
                {[0.5, -0.5].map((y) => (
                    <mesh key={y} position={[0, y, 0]}>
                        <cylinderGeometry args={[0.26, 0.26, 0.1, 32]} />
                        <meshStandardMaterial color={GOLD} metalness={1} roughness={0.25} />
                    </mesh>
                ))}
                {/* rumbai */}
                <mesh position={[0, -0.82, 0]}>
                    <cylinderGeometry args={[0.04, 0.1, 0.55, 16, 1, true]} />
                    <meshStandardMaterial color="#e2b14d" metalness={0.4} roughness={0.5} side={THREE.DoubleSide} />
                </mesh>
                <mesh position={[0, -0.55, 0]}>
                    <sphereGeometry args={[0.05, 16, 12]} />
                    <meshStandardMaterial color={GOLD} metalness={1} roughness={0.25} />
                </mesh>
                <pointLight color="#ff6a3a" intensity={1.4 * glow} distance={3.5} />
            </group>
        </group>
    );
}
