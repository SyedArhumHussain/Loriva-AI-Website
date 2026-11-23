/**
 * Hero 3D voice orb (Three.js r160, loaded lazily from the CDN).
 *
 * A displaced icosahedron with a fresnel teal→white shader plus a fine particle shell.
 *   - idle: slow breathing
 *   - "energy" (CTA hover / call-flow in view): ripples like a voice waveform
 *   - follows the cursor gently (max 6°)
 * Rendering pauses when off-screen or when the tab is hidden. DPR is capped at 2.
 * main.js only imports this module when WebGL is available, motion is allowed and
 * the device isn't low-power; otherwise the static SVG poster stays.
 *
 * CUSTOMIZE: colors in COLORS, motion in MOTION.
 */

const COLORS = {
  teal: [0.055, 0.541, 0.447],   // #0E8A72
  glow: [0.176, 0.831, 0.749],   // #2DD4BF
  mist: [0.86, 0.95, 0.93],
};

const MOTION = {
  idleAmp: 0.06,
  activeAmp: 0.16,
  maxTilt: (6 * Math.PI) / 180,  // 6°
  breathe: 0.018,
};

const NOISE = /* glsl */ `
vec3 mod289(vec3 x){return x-floor(x*(1.0/289.0))*289.0;}
vec4 mod289(vec4 x){return x-floor(x*(1.0/289.0))*289.0;}
vec4 permute(vec4 x){return mod289(((x*34.0)+1.0)*x);}
vec4 taylorInvSqrt(vec4 r){return 1.79284291400159-0.85373472095314*r;}
float snoise(vec3 v){
  const vec2 C=vec2(1.0/6.0,1.0/3.0);const vec4 D=vec4(0.0,0.5,1.0,2.0);
  vec3 i=floor(v+dot(v,C.yyy));vec3 x0=v-i+dot(i,C.xxx);
  vec3 g=step(x0.yzx,x0.xyz);vec3 l=1.0-g;vec3 i1=min(g.xyz,l.zxy);vec3 i2=max(g.xyz,l.zxy);
  vec3 x1=x0-i1+C.xxx;vec3 x2=x0-i2+C.yyy;vec3 x3=x0-D.yyy;
  i=mod289(i);
  vec4 p=permute(permute(permute(i.z+vec4(0.0,i1.z,i2.z,1.0))+i.y+vec4(0.0,i1.y,i2.y,1.0))+i.x+vec4(0.0,i1.x,i2.x,1.0));
  float n_=0.142857142857;vec3 ns=n_*D.wyz-D.xzx;
  vec4 j=p-49.0*floor(p*ns.z*ns.z);vec4 x_=floor(j*ns.z);vec4 y_=floor(j-7.0*x_);
  vec4 x=x_*ns.x+ns.yyyy;vec4 y=y_*ns.x+ns.yyyy;vec4 h=1.0-abs(x)-abs(y);
  vec4 b0=vec4(x.xy,y.xy);vec4 b1=vec4(x.zw,y.zw);
  vec4 s0=floor(b0)*2.0+1.0;vec4 s1=floor(b1)*2.0+1.0;vec4 sh=-step(h,vec4(0.0));
  vec4 a0=b0.xzyw+s0.xzyw*sh.xxyy;vec4 a1=b1.xzyw+s1.xzyw*sh.zzww;
  vec3 p0=vec3(a0.xy,h.x);vec3 p1=vec3(a0.zw,h.y);vec3 p2=vec3(a1.xy,h.z);vec3 p3=vec3(a1.zw,h.w);
  vec4 norm=taylorInvSqrt(vec4(dot(p0,p0),dot(p1,p1),dot(p2,p2),dot(p3,p3)));
  p0*=norm.x;p1*=norm.y;p2*=norm.z;p3*=norm.w;
  vec4 m=max(0.6-vec4(dot(x0,x0),dot(x1,x1),dot(x2,x2),dot(x3,x3)),0.0);m=m*m;
  return 42.0*dot(m*m,vec4(dot(p0,x0),dot(p1,x1),dot(p2,x2),dot(p3,x3)));
}`;

const DISPLACE = /* glsl */ `
uniform float uTime;
uniform float uAmp;
uniform float uRipple;
float displacement(vec3 p){
  float n = snoise(p * 1.6 + vec3(0.0, uTime * 0.25, uTime * 0.15));
  // voice ripple: bands travelling around the equator, strongest at the middle
  float band = sin(p.y * 9.0 - uTime * 5.0) * (1.0 - abs(p.y)) * 0.06 * uRipple;
  return n * uAmp + band;
}`;

const vertexShader = /* glsl */ `
${NOISE}
${DISPLACE}
varying vec3 vNormal;
varying vec3 vView;
varying float vDisp;
varying float vY;
void main(){
  float d = displacement(normal);
  vec3 pos = position + normal * d;
  vDisp = d;
  vY = position.y;
  vec4 mv = modelViewMatrix * vec4(pos, 1.0);
  vView = -mv.xyz;
  vNormal = normalize(normalMatrix * normal);
  gl_Position = projectionMatrix * mv;
}`;

const fragmentShader = /* glsl */ `
uniform vec3 uTeal;
uniform vec3 uGlow;
uniform vec3 uMist;
varying vec3 vNormal;
varying vec3 vView;
varying float vDisp;
varying float vY;
void main(){
  float fres = pow(1.0 - max(dot(normalize(vNormal), normalize(vView)), 0.0), 2.2);
  float grad = smoothstep(-1.2, 1.2, vY);
  vec3 col = mix(uTeal, uMist, grad * 0.85);
  col = mix(col, uGlow, clamp(vDisp * 4.0, 0.0, 0.6));
  col = mix(col, uTeal, fres * 0.7);
  float alpha = 0.22 + fres * 0.68;
  gl_FragColor = vec4(col, alpha);
}`;

const pointsVertex = /* glsl */ `
${NOISE}
${DISPLACE}
uniform float uSize;
uniform float uPixelRatio;
varying float vAlpha;
void main(){
  vec3 n = normalize(position);
  float d = displacement(n);
  vec3 pos = position + n * (d + 0.06);
  vec4 mv = modelViewMatrix * vec4(pos, 1.0);
  gl_Position = projectionMatrix * mv;
  gl_PointSize = uSize * uPixelRatio * (1.0 / -mv.z);
  vAlpha = 0.35 + clamp(d * 5.0, 0.0, 0.5);
}`;

const pointsFragment = /* glsl */ `
uniform vec3 uTeal;
varying float vAlpha;
void main(){
  float r = length(gl_PointCoord - 0.5);
  if (r > 0.5) discard;
  gl_FragColor = vec4(uTeal, vAlpha * smoothstep(0.5, 0.1, r));
}`;

export async function initOrb(stage, threeUrl) {
  const THREE = await import(threeUrl);

  const canvas = document.createElement('canvas');
  canvas.className = 'orb__canvas';
  canvas.setAttribute('aria-hidden', 'true');
  stage.prepend(canvas);

  const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'low-power' });
  renderer.setClearColor(0x000000, 0);
  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  renderer.setPixelRatio(dpr);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 50);
  camera.position.set(0, 0, 6.2);

  const uniforms = {
    uTime: { value: 0 },
    uAmp: { value: MOTION.idleAmp },
    uRipple: { value: 0 },
    uTeal: { value: new THREE.Vector3(...COLORS.teal) },
    uGlow: { value: new THREE.Vector3(...COLORS.glow) },
    uMist: { value: new THREE.Vector3(...COLORS.mist) },
    uSize: { value: 5.0 },
    uPixelRatio: { value: dpr },
  };

  const group = new THREE.Group();
  scene.add(group);

  const shell = new THREE.Mesh(
    new THREE.IcosahedronGeometry(1.35, 48),
    new THREE.ShaderMaterial({
      vertexShader, fragmentShader, uniforms,
      transparent: true, depthWrite: false,
    }),
  );
  group.add(shell);

  // Non-indexed icosahedron repeats shared vertices; keep one point per position.
  const raw = new THREE.IcosahedronGeometry(1.42, 14).getAttribute('position');
  const seen = new Set();
  const unique = [];
  for (let i = 0; i < raw.count; i++) {
    const x = raw.getX(i), y = raw.getY(i), z = raw.getZ(i);
    const key = `${x.toFixed(3)},${y.toFixed(3)},${z.toFixed(3)}`;
    if (!seen.has(key)) { seen.add(key); unique.push(x, y, z); }
  }
  const dotGeo = new THREE.BufferGeometry();
  dotGeo.setAttribute('position', new THREE.Float32BufferAttribute(unique, 3));

  const dots = new THREE.Points(
    dotGeo,
    new THREE.ShaderMaterial({
      vertexShader: pointsVertex, fragmentShader: pointsFragment, uniforms,
      transparent: true, depthWrite: false,
    }),
  );
  group.add(dots);

  // Size to container
  const resize = () => {
    const { width, height } = stage.getBoundingClientRect();
    if (!width || !height) return;
    renderer.setSize(width, height, false);
    camera.aspect = width / height;
    camera.updateProjectionMatrix();
  };
  const ro = new ResizeObserver(resize);
  ro.observe(stage);
  resize();

  // Cursor follow (max 6°)
  let targetX = 0;
  let targetY = 0;
  window.addEventListener('pointermove', (e) => {
    targetY = ((e.clientX / window.innerWidth) - 0.5) * 2 * MOTION.maxTilt;
    targetX = ((e.clientY / window.innerHeight) - 0.5) * 2 * MOTION.maxTilt;
  }, { passive: true });

  // Energy (voice ripple) driven by custom events from main.js
  let energy = 0;
  window.addEventListener('loriva:orb-energy', (e) => { energy = e.detail?.level ?? 0; });

  // Visibility → render loop control
  let visible = true;
  let running = false;
  let last = performance.now();
  const io = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; tick(); }, { threshold: 0 });
  io.observe(stage);
  document.addEventListener('visibilitychange', tick);

  function tick() {
    const shouldRun = visible && !document.hidden;
    if (shouldRun && !running) {
      running = true;
      last = performance.now();
      requestAnimationFrame(frame);
    } else if (!shouldRun) {
      running = false;
    }
  }

  let first = true;
  function frame(now) {
    if (!running) return;
    const dt = Math.min((now - last) / 1000, 0.05);
    last = now;
    const t = (uniforms.uTime.value += dt);

    const ease = 1 - Math.pow(0.02, dt);
    uniforms.uAmp.value += ((energy ? MOTION.activeAmp : MOTION.idleAmp) - uniforms.uAmp.value) * ease;
    uniforms.uRipple.value += (energy - uniforms.uRipple.value) * ease;

    group.rotation.x += (targetX - group.rotation.x) * ease;
    group.rotation.y += (targetY + t * 0.08 - group.rotation.y) * ease; // slow drift + cursor
    const s = 1 + Math.sin(t * 0.8) * MOTION.breathe;
    group.scale.setScalar(s);

    renderer.render(scene, camera);
    if (first) {
      first = false;
      stage.classList.add('is-live');
    }
    requestAnimationFrame(frame);
  }

  tick();
}
