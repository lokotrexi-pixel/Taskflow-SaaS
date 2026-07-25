# Opened Files
## File Name
resources\js\robot.js
## File Content
import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';

console.log("Robot JS Loaded");

const container = document.getElementById("robot3d");

if (!container) {

    console.log("Robot container tidak ditemukan");

} else {

    /*
    |--------------------------------------------------------------------------
    | Scene
    |--------------------------------------------------------------------------
    */

    const scene = new THREE.Scene();

    /*
    |--------------------------------------------------------------------------
    | Camera
    |--------------------------------------------------------------------------
    */

    const camera = new THREE.PerspectiveCamera(
        45,
        container.clientWidth / container.clientHeight,
        0.1,
        100
    );

    camera.position.set(0, 0.8, 5);

    /*
    |--------------------------------------------------------------------------
    | Renderer
    |--------------------------------------------------------------------------
    */

    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true
    });

    renderer.setPixelRatio(window.devicePixelRatio);

    renderer.setSize(
        container.clientWidth,
        container.clientHeight
    );

    renderer.outputColorSpace = THREE.SRGBColorSpace;

    renderer.setClearAlpha(0);

    renderer.shadowMap.enabled = true;

    container.appendChild(renderer.domElement);

    /*
    |--------------------------------------------------------------------------
    | Lighting
    |--------------------------------------------------------------------------
    */

    const ambient = new THREE.AmbientLight(0xffffff, 3);
    scene.add(ambient);

    const directional = new THREE.DirectionalLight(0xffffff, 5);
    directional.position.set(5, 8, 5);
    scene.add(directional);

    const fill = new THREE.DirectionalLight(0x60A5FA, 2);
    fill.position.set(-5, 2, 5);
    scene.add(fill);

/*
|--------------------------------------------------------------------------
| Back Lights
|--------------------------------------------------------------------------
*/

const backBlue = new THREE.PointLight(0x4F7CFF, 20, 15);
backBlue.position.set(0, 2.5, -4);
scene.add(backBlue);

const backPurple = new THREE.PointLight(0x7C3AED, 12, 18);
backPurple.position.set(0, 3.5, -6);
scene.add(backPurple);

const spot = new THREE.SpotLight(0x4F7CFF, 30);

spot.position.set(0,5,-6);

spot.target.position.set(0,2,0);

spot.angle = 0.8;

spot.penumbra = 1;

spot.decay = 1.5;

scene.add(spot);

scene.add(spot.target);
    
    /*
    |--------------------------------------------------------------------------
    | Load Robot
    |--------------------------------------------------------------------------
    */

    const loader = new GLTFLoader();

    let robot;

    loader.load(

        "/models/robot.glb",

        (gltf) => {

            robot = gltf.scene;

            robot.scale.set(3.3, 3.3, 3.5);

            robot.position.set(0.2, 10, -1);

            robot.traverse((child) => {

                console.log(child.name, child.type);

                if (!child.isMesh) return;

                /*
                |--------------------------------------------------------------------------
                | Hide unwanted mesh
                |--------------------------------------------------------------------------
                */

                const name = child.name.toLowerCase();

                if (
                    name.includes("plane") ||
                    name.includes("screen") ||
                    name.includes("dashboard") ||
                    name.includes("background") ||
                    name.includes("backdrop") ||
                    name.includes("shadow")
                ) {

                    console.log("Hidden:", child.name);

                    child.visible = false;

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | Force material
                |--------------------------------------------------------------------------
                */

                const material = child.material;

                material.transparent = false;
                material.opacity = 1;
                material.depthWrite = true;
                material.depthTest = true;
                material.side = THREE.DoubleSide;
                material.needsUpdate = true;

                child.castShadow = true;
                child.receiveShadow = true;

            });

            scene.add(robot);

            console.log("Robot Loaded");

        },

        undefined,

        (error) => {

            console.error(error);

        }

    );

    /*
    |--------------------------------------------------------------------------
    | Mouse Rotation
    |--------------------------------------------------------------------------
    */

    let mouseX = 0;

    window.addEventListener("mousemove", (e) => {

        mouseX = (e.clientX / window.innerWidth - 0.5) * 0.8;

    });

    /*
    |--------------------------------------------------------------------------
    | Animation
    |--------------------------------------------------------------------------
    */

    const clock = new THREE.Clock();

    function animate() {

        requestAnimationFrame(animate);

        if (robot) {

            const t = clock.getElapsedTime();

            robot.rotation.y += 0.003;

            robot.rotation.y += (mouseX - robot.rotation.y) * 0.04;

            robot.position.y = 1 + Math.sin(t * 2) * 0.08;

        }

        renderer.render(scene, camera);

    }

    animate();

    /*
    |--------------------------------------------------------------------------
    | Resize
    |--------------------------------------------------------------------------
    */

    window.addEventListener("resize", () => {

        camera.aspect =
            container.clientWidth / container.clientHeight;

        camera.updateProjectionMatrix();

        renderer.setSize(
            container.clientWidth,
            container.clientHeight
        );

    });

}
# Opened Files
## File Name
package.json
## File Content
{
    "$schema": "https://www.schemastore.org/package.json",
    "private": true,
    "type": "module",
    "scripts": {
        "build": "vite build",
        "dev": "vite"
    },
    "devDependencies": {
        "@tailwindcss/forms": "^0.5.2",
        "@tailwindcss/vite": "^4.0.0",
        "alpinejs": "^3.4.2",
        "autoprefixer": "^10.4.2",
        "concurrently": "^9.0.1",
        "laravel-vite-plugin": "^3.1",
        "postcss": "^8.4.31",
        "tailwindcss": "^3.1.0",
        "vite": "^8.0.0"
    },
    "dependencies": {
        "chart.js": "^4.5.1",
        "gsap": "^3.15.0",
        "lenis": "^1.3.25",
        "lucide": "^1.23.0",
        "three": "^0.185.1"
    }
}

