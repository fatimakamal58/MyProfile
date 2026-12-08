import { triangles } from './mesh.js';

const stage = document.querySelector('.stage');
const choices = document.querySelectorAll('.spots input');
const canvas = stage.querySelector('canvas');
const reduced = matchMedia('(prefers-reduced-motion: reduce)');
const description = [
  'A yellow chair faces the desk and open laptop.',
  'The yellow chair faces an open book by the window, under a warm lamp.'
];
let position = 0;
let target = 0;
let frame = 0;
let paint;

function selectMode(value) {
  target = value === 'read' ? 1 : 0;
  stage.setAttribute('aria-label', (target ? stage.dataset.readLabel : stage.dataset.workLabel) || description[target]);
  cancelAnimationFrame(frame);
  if (!paint || reduced.matches) {
    position = target;
    canvas.hidden = true;
    return;
  }
  const from = position;
  const distance = Math.abs(target - from);
  if (distance === 0) return;
  const started = performance.now();
  const duration = Math.max(220, 900 * distance);
  function draw(time) {
    const t = Math.min(1, (time - started) / duration);
    const blend = t * t * (3 - 2 * t);
    position = from + (target - from) * blend;
    paint(position);
    if (t < 1) frame = requestAnimationFrame(draw);
  }
  paint(from);
  canvas.hidden = false;
  frame = requestAnimationFrame(draw);
}
choices.forEach(choice => choice.addEventListener('change', () => selectMode(choice.value)));
reduced.addEventListener('change', () => selectMode(target ? 'read' : 'work'));

async function makeRenderer() {
  const images = [...stage.querySelectorAll('img')];
  await Promise.all(images.map(image => image.decode()));
  const gl = canvas.getContext('webgl', { alpha: false, antialias: false, depth: false });
  if (!gl) return;
  const program = gl.createProgram();
  function attach(type, source) {
    const shader = gl.createShader(type);
    gl.shaderSource(shader, source);
    gl.compileShader(shader);
    gl.attachShader(program, shader);
  }
  attach(gl.VERTEX_SHADER, `
    attribute vec4 poses;
    uniform float progress;
    varying vec2 workUV;
    varying vec2 readUV;
    void main() {
      workUV = poses.xy;
      readUV = poses.zw;
      vec2 uv = mix(workUV, readUV, progress);
      gl_Position = vec4(uv.x * 2.0 - 1.0, 1.0 - uv.y * 2.0, 0.0, 1.0);
    }`);
  attach(gl.FRAGMENT_SHADER, `
    precision mediump float;
    uniform sampler2D work;
    uniform sampler2D reading;
    uniform float progress;
    varying vec2 workUV;
    varying vec2 readUV;
    void main() {
      float light = smoothstep(0.1, 0.9, progress);
      gl_FragColor = mix(texture2D(work, workUV), texture2D(reading, readUV), light);
    }`);
  gl.linkProgram(program);
  if (!gl.getProgramParameter(program, gl.LINK_STATUS)) return;
  gl.useProgram(program);
  const buffer = gl.createBuffer();
  gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
  gl.bufferData(gl.ARRAY_BUFFER, triangles, gl.STATIC_DRAW);
  const poses = gl.getAttribLocation(program, 'poses');
  gl.enableVertexAttribArray(poses);
  gl.vertexAttribPointer(poses, 4, gl.FLOAT, false, 0, 0);
  images.forEach((image, index) => {
    gl.activeTexture(gl.TEXTURE0 + index);
    gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
    gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, image);
    gl.uniform1i(gl.getUniformLocation(program, index ? 'reading' : 'work'), index);
  });
  canvas.width = images[0].naturalWidth;
  canvas.height = images[0].naturalHeight;
  gl.viewport(0, 0, canvas.width, canvas.height);
  const progress = gl.getUniformLocation(program, 'progress');
  paint = value => {
    gl.uniform1f(progress, value);
    gl.drawArrays(gl.TRIANGLES, 0, triangles.length / 4);
  };
  canvas.addEventListener('webglcontextlost', () => {
    cancelAnimationFrame(frame);
    canvas.hidden = true;
    paint = undefined;
    position = target;
  });
}
selectMode(document.querySelector('.spots input:checked').value);
makeRenderer().catch(() => { canvas.hidden = true; });
