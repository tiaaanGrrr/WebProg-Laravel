/*
 * Simulasi Altar 3D (Paket Custom).
 * Semua objek dibuat prosedural (tanpa file model), jadi ringan dan tidak perlu unduh aset.
 *
 * Komunikasi dengan halaman Blade lewat event window:
 *   altar:update     detail = { meja, hiolo, hio, lilin, persembahan: [], kertas, minyak }  (kunci tampilan, null = tidak dipakai)
 *   altar:autorotate detail = true/false
 *   altar:reset      kembalikan posisi kamera
 *   altar:snapshot   unduh gambar penataan (PNG)
 */
import { useEffect, useMemo, useRef, useState } from 'react';
import { Canvas, useFrame, useThree } from '@react-three/fiber';
import { ContactShadows, Environment, Lightformer, OrbitControls, PerformanceMonitor } from '@react-three/drei';
import { Bloom, EffectComposer, Vignette } from '@react-three/postprocessing';
import * as THREE from 'three';
import { Censer, Incense, Lantern, Smoke, GOLD, incenseTips } from './objects.jsx';

const EMPTY = { meja: null, hiolo: null, hio: null, lilin: null, persembahan: [], kertas: null, minyak: null };
const TABLE_H = 1.5;

/* ---------- Animasi muncul saat barang ditambahkan ---------- */
function PopIn({ children, ...props }) {
    const ref = useRef();
    const t = useRef(0);
    useFrame((_, delta) => {
        if (!ref.current || t.current >= 1) return;
        t.current = Math.min(1, t.current + delta * 2.4);
        const k = 1 - Math.pow(1 - t.current, 3);
        const overshoot = 1 + Math.sin(t.current * Math.PI) * 0.12;
        ref.current.scale.setScalar(Math.max(0.001, k * overshoot));
        ref.current.position.y = (props.position?.[1] ?? 0) + (1 - k) * 0.35;
    });
    return <group ref={ref} {...props} scale={0.001}>{children}</group>;
}

const gold = <meshStandardMaterial color={GOLD} metalness={1} roughness={0.25} envMapIntensity={1.3} />;

/* ---------- Meja altar ---------- */
function Table({ variant }) {
    const look = {
        jati: { color: '#6b3e22', roughness: 0.55, trim: false, cloth: true },
        merah: { color: '#8a0f15', roughness: 0.25, trim: true, cloth: true },
        hitam: { color: '#1b1615', roughness: 0.7, trim: false, cloth: false },
        polos: { color: '#b39c80', roughness: 0.8, trim: false, cloth: false },
    }[variant ?? 'polos'];
    const wood = <meshPhysicalMaterial color={look.color} roughness={look.roughness} clearcoat={variant === 'merah' ? 1 : 0.2} clearcoatRoughness={0.2} />;
    const slim = variant === 'hitam' || !variant;
    const legW = slim ? 0.09 : 0.15;

    return (
        <group>
            {/* Daun meja */}
            <mesh position={[0, -0.06, 0]} castShadow receiveShadow>
                <boxGeometry args={[3.2, 0.12, 1.6]} />{wood}
            </mesh>
            {/* Kaki */}
            {[[-1, -1], [1, -1], [-1, 1], [1, 1]].map(([sx, sz]) => (
                <mesh key={`${sx}${sz}`} position={[sx * 1.48, -TABLE_H / 2 - 0.06, sz * 0.7]} castShadow>
                    <boxGeometry args={[legW, TABLE_H - 0.12, legW]} />{wood}
                </mesh>
            ))}
            {/* Panel depan (apron) */}
            {!slim && (
                <mesh position={[0, -0.3, 0.74]} castShadow>
                    <boxGeometry args={[2.9, 0.36, 0.06]} />{wood}
                </mesh>
            )}
            {/* Ukiran / medali */}
            {variant === 'jati' && [-0.95, 0, 0.95].map((x) => (
                <mesh key={x} position={[x, -0.3, 0.78]} rotation={[Math.PI / 2, 0, 0]}>
                    <cylinderGeometry args={[0.11, 0.11, 0.03, 32]} />
                    <meshStandardMaterial color="#4a2814" roughness={0.6} />
                </mesh>
            ))}
            {look.trim && (
                <>
                    {[[0, 0.005, 0.8, 3.22, 0.03, 0.03], [0, 0.005, -0.8, 3.22, 0.03, 0.03], [1.6, 0.005, 0, 0.03, 0.03, 1.62], [-1.6, 0.005, 0, 0.03, 0.03, 1.62],
                        [0, -0.13, 0.775, 2.92, 0.03, 0.02], [0, -0.47, 0.775, 2.92, 0.03, 0.02]].map(([x, y, z, w, h, d], i) => (
                        <mesh key={i} position={[x, y, z]}><boxGeometry args={[w, h, d]} />{gold}</mesh>
                    ))}
                    <mesh position={[0, -0.3, 0.79]} rotation={[Math.PI / 2, 0, 0]}>
                        <cylinderGeometry args={[0.13, 0.13, 0.03, 40]} />{gold}
                    </mesh>
                </>
            )}
            {/* Rak bawah untuk meja minimalis */}
            {variant === 'hitam' && (
                <mesh position={[0, -TABLE_H + 0.35, 0]} castShadow receiveShadow>
                    <boxGeometry args={[2.95, 0.05, 1.4]} />{wood}
                </mesh>
            )}
            {/* Kain altar merah dengan garis emas */}
            {look.cloth && (
                <group>
                    <mesh position={[0, 0.003, 0.05]} receiveShadow>
                        <boxGeometry args={[1.5, 0.006, 1.52]} />
                        <meshStandardMaterial color="#b0161d" roughness={0.85} />
                    </mesh>
                    <mesh position={[0, -0.33, 0.815]}>
                        <boxGeometry args={[1.5, 0.66, 0.01]} />
                        <meshStandardMaterial color="#b0161d" roughness={0.85} />
                    </mesh>
                    {[-0.1, -0.56].map((y) => (
                        <mesh key={y} position={[0, y, 0.822]}><boxGeometry args={[1.5, 0.035, 0.005]} />{gold}</mesh>
                    ))}
                </group>
            )}
        </group>
    );
}

/* ---------- Hiolo + hio + asap ---------- */
function CeramicCenser() {
    const profile = useMemo(() => [[0, 0], [0.62, 0], [0.66, 0.06], [0.6, 0.1], [0.86, 0.3], [1.0, 0.62], [1.02, 0.86], [1.1, 0.92], [1.08, 0.98], [0.96, 0.96]]
        .map(([x, y]) => new THREE.Vector2(x, y)), []);
    return (
        <group>
            <mesh castShadow receiveShadow>
                <latheGeometry args={[profile, 96]} />
                <meshPhysicalMaterial color="#a3141b" roughness={0.15} clearcoat={1} clearcoatRoughness={0.05} />
            </mesh>
            <mesh position={[0, 0.95, 0]} rotation={[Math.PI / 2, 0, 0]}>
                <torusGeometry args={[1.04, 0.04, 12, 96]} />{gold}
            </mesh>
            <mesh position={[0, 0.88, 0]} rotation={[-Math.PI / 2, 0, 0]}>
                <circleGeometry args={[0.96, 64]} />
                <meshStandardMaterial color="#3b2a22" roughness={1} />
            </mesh>
        </group>
    );
}

function CenserWithIncense({ variant, hio }) {
    const brass = variant === 'kuningan';
    const scale = brass ? 0.33 : 0.34;
    const baseY = brass ? 0.9 : 0.88;
    const tips = useMemo(() => incenseTips(baseY), [baseY]);
    const STICK_COLORS = {
        gaharu: '#3d2418', cendana: '#a27a52', campur: '#4a2c1c', melati: '#e8e1cf', mawar: '#a3173a', teratai: '#d98aa8',
        cempaka: '#d6b23a', kayumanis: '#8a3a1c', kemenyan: '#c08a3a', lavender: '#7a55b0', pandan: '#4f8a3a',
    };
    const stick = STICK_COLORS[hio] ?? '#a27a52';
    return (
        <group position={[0, brass ? 0.77 * scale : 0, -0.32]} scale={scale}>
            {variant ? (brass ? <Censer /> : <CeramicCenser />) : null}
            {hio && (
                <group position={variant ? [0, 0, 0] : [0, -0.8, 0]}>
                    {!variant && (
                        <mesh position={[0, 0.84, 0]}>
                            <cylinderGeometry args={[0.35, 0.4, 0.12, 32]} />
                            <meshStandardMaterial color="#5b463b" roughness={0.9} />
                        </mesh>
                    )}
                    <Incense baseY={baseY} stickColor={stick} />
                    <Smoke origins={tips} perSource={220} />
                </group>
            )}
        </group>
    );
}

/* ---------- Lilin ---------- */
function Flame({ position = [0, 0, 0], size = 1, light = 1.2 }) {
    const ref = useRef();
    const lightRef = useRef();
    const seed = useMemo(() => Math.random() * 10, []);
    useFrame(({ clock }) => {
        const t = clock.elapsedTime + seed;
        const f = 1 + Math.sin(t * 13) * 0.06 + Math.sin(t * 7.3) * 0.05;
        if (ref.current) {
            ref.current.scale.set(size * (0.85 + Math.sin(t * 9) * 0.04), size * f * 1.6, size * 0.85);
            ref.current.rotation.z = Math.sin(t * 3) * 0.06;
        }
        if (lightRef.current) lightRef.current.intensity = light * f;
    });
    return (
        <group position={position}>
            <mesh ref={ref} position={[0, 0.04 * size, 0]}>
                <sphereGeometry args={[0.035, 16, 12]} />
                <meshStandardMaterial color="#ffd27a" emissive="#ff9a2e" emissiveIntensity={6} toneMapped={false} />
            </mesh>
            <pointLight ref={lightRef} position={[0, 0.1, 0]} color="#ffb24a" intensity={light} distance={2.6} decay={2} />
        </group>
    );
}

function DragonCandle({ x }) {
    const spiral = useMemo(() => {
        const pts = [];
        for (let i = 0; i <= 120; i++) {
            const t = i / 120;
            const a = t * Math.PI * 5;
            pts.push(new THREE.Vector3(Math.cos(a) * 0.1, 0.12 + t * 0.62, Math.sin(a) * 0.1));
        }
        return new THREE.CatmullRomCurve3(pts);
    }, []);
    return (
        <group position={[x, 0, -0.38]}>
            <mesh position={[0, 0.04, 0]} castShadow>
                <cylinderGeometry args={[0.13, 0.17, 0.08, 32]} />{gold}
            </mesh>
            <mesh position={[0, 0.48, 0]} castShadow>
                <cylinderGeometry args={[0.085, 0.09, 0.8, 32]} />
                <meshStandardMaterial color="#b3121a" roughness={0.45} />
            </mesh>
            <mesh>
                <tubeGeometry args={[spiral, 160, 0.018, 8, false]} />{gold}
            </mesh>
            <mesh position={[0, 0.9, 0]}>
                <cylinderGeometry args={[0.004, 0.004, 0.04, 6]} />
                <meshStandardMaterial color="#222" />
            </mesh>
            <Flame position={[0, 0.92, 0]} size={1.2} light={1.6} />
        </group>
    );
}

function LotusCandle({ position }) {
    const petals = useMemo(() => Array.from({ length: 8 }, (_, i) => (i / 8) * Math.PI * 2), []);
    return (
        <group position={position}>
            {petals.map((a, i) => (
                <mesh key={i} position={[Math.cos(a) * 0.07, 0.04, Math.sin(a) * 0.07]} rotation={[0, -a, 0.6]} scale={[0.07, 0.03, 0.04]} castShadow>
                    <sphereGeometry args={[1, 16, 12]} />
                    <meshStandardMaterial color={i % 2 ? '#e2485a' : '#f07a8a'} roughness={0.5} />
                </mesh>
            ))}
            <mesh position={[0, 0.08, 0]}>
                <cylinderGeometry args={[0.045, 0.05, 0.1, 24]} />
                <meshStandardMaterial color="#c0141d" roughness={0.5} />
            </mesh>
            <Flame position={[0, 0.14, 0]} size={0.8} light={0.7} />
        </group>
    );
}

function Candles({ variant }) {
    if (variant === 'teratai') {
        const spots = [[-1.12, -0.4], [-0.92, -0.25], [-1.05, -0.12], [1.12, -0.4], [0.92, -0.25], [1.05, -0.12]];
        return spots.map(([x, z], i) => <LotusCandle key={i} position={[x, 0, z]} />);
    }
    return <>{[-1, 1].map((s) => <DragonCandle key={s} x={s * 1.0} />)}</>;
}

/* ---------- Persembahan ---------- */
function Fruit({ color, radius = 0.085 }) {
    const spots = [[0.09, 0, 0], [-0.09, 0, 0], [0, 0, 0.09], [0, 0, -0.09], [0, 0.11, 0]];
    return spots.map(([x, y, z], i) => (
        <mesh key={i} position={[x, radius + 0.04 + y, z]} castShadow>
            <sphereGeometry args={[radius, 24, 16]} />
            <meshStandardMaterial color={color} roughness={0.55} />
        </mesh>
    ));
}

function Plate({ kind, position }) {
    const profile = useMemo(() => {
        const pts = kind === 'brass'
            ? [[0, 0], [0.09, 0], [0.1, 0.02], [0.05, 0.05], [0.05, 0.1], [0.24, 0.13], [0.27, 0.16], [0.25, 0.165], [0, 0.135]]
            : [[0, 0], [0.12, 0], [0.13, 0.015], [0.26, 0.06], [0.28, 0.075], [0.26, 0.08], [0, 0.03]];
        return pts.map(([x, y]) => new THREE.Vector2(x, y));
    }, [kind]);
    const brass = kind === 'brass';
    return (
        <group position={position}>
            <mesh castShadow receiveShadow>
                <latheGeometry args={[profile, 64]} />
                {brass ? gold : <meshPhysicalMaterial color="#f7f5f0" roughness={0.15} clearcoat={1} />}
            </mesh>
            {!brass && (
                <mesh position={[0, 0.074, 0]} rotation={[Math.PI / 2, 0, 0]}>
                    <torusGeometry args={[0.255, 0.008, 8, 64]} />
                    <meshStandardMaterial color="#1f4fa0" roughness={0.3} />
                </mesh>
            )}
            <group position={[0, brass ? 0.09 : 0.0, 0]}>
                <Fruit color={brass ? '#f08a17' : '#b5121b'} />
            </group>
        </group>
    );
}

function TeaCups() {
    const profile = useMemo(() => [[0, 0], [0.045, 0], [0.05, 0.01], [0.07, 0.08], [0.072, 0.085], [0.066, 0.085], [0, 0.02]].map(([x, y]) => new THREE.Vector2(x, y)), []);
    return [-0.24, 0, 0.24].map((x) => (
        <group key={x} position={[x, 0, 0.5]}>
            <mesh castShadow>
                <latheGeometry args={[profile, 48]} />
                <meshPhysicalMaterial color="#fbfaf7" roughness={0.12} clearcoat={1} side={THREE.DoubleSide} />
            </mesh>
            <mesh position={[0, 0.084, 0]} rotation={[Math.PI / 2, 0, 0]}>
                <torusGeometry args={[0.069, 0.004, 8, 48]} />
                <meshStandardMaterial color="#b3121a" />
            </mesh>
            <mesh position={[0, 0.07, 0]} rotation={[-Math.PI / 2, 0, 0]}>
                <circleGeometry args={[0.062, 32]} />
                <meshStandardMaterial color="#7a4a1c" roughness={0.2} />
            </mesh>
        </group>
    ));
}

function Offerings({ items }) {
    const brass = items.includes('piring-kuningan');
    const porcelain = items.includes('piring-porselen');
    const plates = [];
    if (brass) plates.push(['brass', [-0.55, 0, 0.28]], ['brass', [0.55, 0, 0.28]]);
    if (porcelain) {
        const x = brass ? 1.02 : 0.55;
        const z = brass ? 0.5 : 0.28;
        plates.push(['porcelain', [-x, 0, z]], ['porcelain', [x, 0, z]]);
    }
    return (
        <>
            {plates.map(([kind, pos]) => (
                <PopIn key={`${kind}${pos[0]}`} position={pos}><Plate kind={kind} position={[0, 0, 0]} /></PopIn>
            ))}
            {items.includes('cangkir') && <PopIn key="cups" position={[0, 0, 0]}><TeaCups /></PopIn>}
        </>
    );
}

/* ---------- Kertas sembahyang & pelita ---------- */
function PaperStack({ variant }) {
    const color = variant === 'emas' ? '#d9a93a' : '#c9ccd1';
    return (
        <group position={[-1.3, 0, 0.42]} rotation={[0, 0.35, 0]}>
            {Array.from({ length: 7 }).map((_, i) => (
                <mesh key={i} position={[Math.sin(i * 1.7) * 0.01, 0.012 + i * 0.022, Math.cos(i * 2.3) * 0.01]} rotation={[0, Math.sin(i) * 0.06, 0]} castShadow>
                    <boxGeometry args={[0.36, 0.018, 0.27]} />
                    <meshStandardMaterial color={color} metalness={0.75} roughness={0.35} />
                </mesh>
            ))}
            <mesh position={[0, 0.09, 0]}>
                <boxGeometry args={[0.37, 0.16, 0.05]} />
                <meshStandardMaterial color="#b3121a" roughness={0.6} />
            </mesh>
        </group>
    );
}

function OilLamp() {
    return (
        <group position={[1.3, 0, 0.42]}>
            <mesh position={[0, 0.11, 0]} castShadow>
                <cylinderGeometry args={[0.09, 0.07, 0.22, 32, 1, true]} />
                <meshPhysicalMaterial color="#ffffff" transmission={0.9} roughness={0.05} thickness={0.05} transparent opacity={0.55} side={THREE.DoubleSide} />
            </mesh>
            <mesh position={[0, 0.07, 0]}>
                <cylinderGeometry args={[0.078, 0.068, 0.12, 32]} />
                <meshStandardMaterial color="#e0a321" transparent opacity={0.85} roughness={0.1} />
            </mesh>
            <mesh position={[0, 0.135, 0]}>
                <cylinderGeometry args={[0.03, 0.03, 0.01, 16]} />
                <meshStandardMaterial color="#f1e6c8" />
            </mesh>
            <Flame position={[0, 0.15, 0]} size={0.7} light={0.6} />
        </group>
    );
}

/* ---------- Latar ---------- */
function Backdrop() {
    return (
        <group>
            <mesh position={[0, 1.2, -1.6]} receiveShadow>
                <planeGeometry args={[16, 9]} />
                <meshStandardMaterial color="#3b0e13" roughness={0.9} />
            </mesh>
            {/* Panel dinding dengan bingkai emas */}
            <mesh position={[0, 1.15, -1.58]}>
                <planeGeometry args={[2.6, 1.9]} />
                <meshStandardMaterial color="#5a1118" roughness={0.8} />
            </mesh>
            {[[0, 2.1, 2.7, 0.05], [0, 0.2, 2.7, 0.05], [-1.33, 1.15, 0.05, 1.95], [1.33, 1.15, 0.05, 1.95]].map(([x, y, w, h], i) => (
                <mesh key={i} position={[x, y, -1.57]}><boxGeometry args={[w, h, 0.02]} />{gold}</mesh>
            ))}
            <mesh position={[0, 1.15, -1.56]} rotation={[Math.PI / 2, 0, 0]}>
                <cylinderGeometry args={[0.42, 0.42, 0.02, 64]} />
                <meshStandardMaterial color="#8a1219" roughness={0.6} />
            </mesh>
            <mesh position={[0, 1.15, -1.55]}>
                <torusGeometry args={[0.42, 0.02, 12, 64]} />{gold}
            </mesh>
            <mesh position={[0, -TABLE_H, 0]} rotation={[-Math.PI / 2, 0, 0]} receiveShadow>
                <planeGeometry args={[16, 10]} />
                <meshStandardMaterial color="#21100c" roughness={0.95} />
            </mesh>
            <Lantern position={[-2.4, 1.55, -0.9]} scale={0.42} glow={1} />
            <Lantern position={[2.4, 1.55, -0.9]} scale={0.42} glow={1} speed={0.8} />
        </group>
    );
}

/* ---------- Kamera ---------- */
function CameraControls({ autoRotate }) {
    const controls = useRef();
    const { camera } = useThree();
    useEffect(() => {
        const reset = () => {
            camera.position.set(0, 1.45, 4.5);
            controls.current?.target.set(0, 0.2, 0);
            controls.current?.update();
        };
        window.addEventListener('altar:reset', reset);
        return () => window.removeEventListener('altar:reset', reset);
    }, [camera]);
    return (
        <OrbitControls ref={controls} target={[0, 0.2, 0]} enablePan={false} minDistance={2.4} maxDistance={7}
            minPolarAngle={0.55} maxPolarAngle={1.5} minAzimuthAngle={-1.1} maxAzimuthAngle={1.1}
            autoRotate={autoRotate} autoRotateSpeed={0.7} enableDamping dampingFactor={0.08} />
    );
}

function PhotoCamera({ photo }) {
    const { camera } = useThree();
    useEffect(() => {
        camera.position.set(...photo.camera);
        camera.lookAt(...(photo.target ?? [0, 0, 0]));
        camera.updateProjectionMatrix();
    }, [camera, photo]);
    return null;
}

function Snapshot() {
    const { gl } = useThree();
    useEffect(() => {
        const save = () => {
            const link = document.createElement('a');
            link.download = 'penataan-altar.png';
            link.href = gl.domElement.toDataURL('image/png');
            link.click();
        };
        window.addEventListener('altar:snapshot', save);
        return () => window.removeEventListener('altar:snapshot', save);
    }, [gl]);
    return null;
}

/* Isi altar sesuai pilihan */
function Arrangement({ sel }) {
    return (
        <>
            <Table key={`meja-${sel.meja}`} variant={sel.meja} />
            {(sel.hiolo || sel.hio) && (
                <PopIn key={`hiolo-${sel.hiolo}-${sel.hio}`} position={[0, 0, 0]}>
                    <CenserWithIncense variant={sel.hiolo} hio={sel.hio} />
                </PopIn>
            )}
            {sel.lilin && <PopIn key={`lilin-${sel.lilin}`} position={[0, 0, 0]}><Candles variant={sel.lilin} /></PopIn>}
            <Offerings items={sel.persembahan ?? []} />
            {sel.kertas && <PopIn key={`kertas-${sel.kertas}`} position={[0, 0, 0]}><PaperStack variant={sel.kertas} /></PopIn>}
            {sel.minyak && <PopIn key="minyak" position={[0, 0, 0]}><OilLamp /></PopIn>}
        </>
    );
}

export default function AltarScene({ onReady, paused = false }) {
    const photo = window.__altarPhoto ?? null; // mode foto produk (dipakai saat membuat gambar katalog)
    const [sel, setSel] = useState(() => ({ ...EMPTY, ...(photo?.sel ?? window.__altarSelection ?? {}) }));
    const [autoRotate, setAutoRotate] = useState(false);
    const maxDpr = Math.min(window.devicePixelRatio || 1, 1.6);
    const [dpr, setDpr] = useState(maxDpr);
    const [hq, setHq] = useState(true);

    useEffect(() => {
        const update = (e) => setSel({ ...EMPTY, ...e.detail });
        const rotate = (e) => setAutoRotate(Boolean(e.detail));
        window.addEventListener('altar:update', update);
        window.addEventListener('altar:autorotate', rotate);
        return () => { window.removeEventListener('altar:update', update); window.removeEventListener('altar:autorotate', rotate); };
    }, []);

    return (
        <Canvas
            dpr={photo ? 2 : dpr}
            shadows={hq}
            frameloop={paused ? 'never' : 'always'}
            camera={{ position: photo?.camera ?? [0, 1.45, 4.5], fov: photo?.fov ?? 40 }}
            gl={{ antialias: true, preserveDrawingBuffer: true, powerPreference: 'high-performance' }}
            onCreated={({ gl }) => {
                gl.toneMapping = THREE.ACESFilmicToneMapping;
                gl.toneMappingExposure = 1.1;
                onReady?.();
            }}
        >
            <PerformanceMonitor flipflops={3} onDecline={() => { setDpr(1); setHq(false); }} onFallback={() => { setDpr(0.8); setHq(false); }} />
            <color attach="background" args={[photo?.bg ?? '#1a0709']} />
            {!photo && <fog attach="fog" args={['#1a0709', 7, 14]} />}

            <ambientLight intensity={photo ? 0.7 : 0.35} />
            <spotLight position={[2.5, 5, 3.5]} angle={0.5} penumbra={0.9} intensity={photo ? 50 : 38} color="#ffe2b8" castShadow shadow-mapSize={[1024, 1024]} shadow-bias={-0.0004} />
            <pointLight position={[-3, 1.5, 2.5]} intensity={photo ? 4 : 6} color="#ff6a3a" />
            <Environment resolution={256} frames={1}>
                <Lightformer form="rect" intensity={3} color="#ffe3b3" position={[0, 5, -3]} scale={[10, 2, 1]} />
                <Lightformer form="rect" intensity={2} color="#ff7a46" position={[-6, 1, 1]} rotation-y={Math.PI / 2} scale={[4, 6, 1]} />
                <Lightformer form="ring" intensity={2.5} color="#ffcf7a" position={[5, 2, 2]} rotation-y={-Math.PI / 2} scale={3} />
                {/* Cahaya dari atas supaya kuningan/emas yang menghadap ke atas tetap berkilau */}
                <Lightformer form="rect" intensity={2.2} color="#fff1d6" position={[0, 6, 1.5]} rotation-x={Math.PI / 2} scale={[8, 5, 1]} />
            </Environment>

            {!photo && <Backdrop />}
            {photo?.only ? <Arrangement sel={{ ...EMPTY, ...photo.sel, meja: photo.sel.meja ?? undefined }} /> : <Arrangement sel={sel} />}
            {photo && <ContactShadows position={[0, -TABLE_H + 0.001, 0]} opacity={0.5} scale={8} blur={2.4} far={2} />}

            {photo ? <PhotoCamera photo={photo} /> : <CameraControls autoRotate={autoRotate} />}
            <Snapshot />
            {hq && !photo && (
                <EffectComposer multisampling={0}>
                    <Bloom mipmapBlur intensity={0.9} luminanceThreshold={0.6} luminanceSmoothing={0.2} />
                    <Vignette offset={0.3} darkness={0.6} />
                </EffectComposer>
            )}
        </Canvas>
    );
}
