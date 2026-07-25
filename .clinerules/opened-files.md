# Opened Files
## File Name
app\View\Components\GuestLayout.php
## File Content
<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}

# Opened Files
## File Name
resources\views\components\danger-button.blade.php
## File Content
<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>

# Opened Files
## File Name
resources\views\components\application-logo.blade.php
## File Content
<svg viewBox="0 0 316 316" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    <path d="M305.8 81.125C305.77 80.995 305.69 80.885 305.65 80.755C305.56 80.525 305.49 80.285 305.37 80.075C305.29 79.935 305.17 79.815 305.07 79.685C304.94 79.515 304.83 79.325 304.68 79.175C304.55 79.045 304.39 78.955 304.25 78.845C304.09 78.715 303.95 78.575 303.77 78.475L251.32 48.275C249.97 47.495 248.31 47.495 246.96 48.275L194.51 78.475C194.33 78.575 194.19 78.725 194.03 78.845C193.89 78.955 193.73 79.045 193.6 79.175C193.45 79.325 193.34 79.515 193.21 79.685C193.11 79.815 192.99 79.935 192.91 80.075C192.79 80.285 192.71 80.525 192.63 80.755C192.58 80.875 192.51 80.995 192.48 81.125C192.38 81.495 192.33 81.875 192.33 82.265V139.625L148.62 164.795V52.575C148.62 52.185 148.57 51.805 148.47 51.435C148.44 51.305 148.36 51.195 148.32 51.065C148.23 50.835 148.16 50.595 148.04 50.385C147.96 50.245 147.84 50.125 147.74 49.995C147.61 49.825 147.5 49.635 147.35 49.485C147.22 49.355 147.06 49.265 146.92 49.155C146.76 49.025 146.62 48.885 146.44 48.785L93.99 18.585C92.64 17.805 90.98 17.805 89.63 18.585L37.18 48.785C37 48.885 36.86 49.035 36.7 49.155C36.56 49.265 36.4 49.355 36.27 49.485C36.12 49.635 36.01 49.825 35.88 49.995C35.78 50.125 35.66 50.245 35.58 50.385C35.46 50.595 35.38 50.835 35.3 51.065C35.25 51.185 35.18 51.305 35.15 51.435C35.05 51.805 35 52.185 35 52.575V232.235C35 233.795 35.84 235.245 37.19 236.025L142.1 296.425C142.33 296.555 142.58 296.635 142.82 296.725C142.93 296.765 143.04 296.835 143.16 296.865C143.53 296.965 143.9 297.015 144.28 297.015C144.66 297.015 145.03 296.965 145.4 296.865C145.5 296.835 145.59 296.775 145.69 296.745C145.95 296.655 146.21 296.565 146.45 296.435L251.36 236.035C252.72 235.255 253.55 233.815 253.55 232.245V174.885L303.81 145.945C305.17 145.165 306 143.725 306 142.155V82.265C305.95 81.875 305.89 81.495 305.8 81.125ZM144.2 227.205L100.57 202.515L146.39 176.135L196.66 147.195L240.33 172.335L208.29 190.625L144.2 227.205ZM244.75 114.995V164.795L226.39 154.225L201.03 139.625V89.825L219.39 100.395L244.75 114.995ZM249.12 57.105L292.81 82.265L249.12 107.425L205.43 82.265L249.12 57.105ZM114.49 184.425L96.13 194.995V85.305L121.49 70.705L139.85 60.135V169.815L114.49 184.425ZM91.76 27.425L135.45 52.585L91.76 77.745L48.07 52.585L91.76 27.425ZM43.67 60.135L62.03 70.705L87.39 85.305V202.545V202.555V202.565C87.39 202.735 87.44 202.895 87.46 203.055C87.49 203.265 87.49 203.485 87.55 203.695V203.705C87.6 203.875 87.69 204.035 87.76 204.195C87.84 204.375 87.89 204.575 87.99 204.745C87.99 204.745 87.99 204.755 88 204.755C88.09 204.905 88.22 205.035 88.33 205.175C88.45 205.335 88.55 205.495 88.69 205.635L88.7 205.645C88.82 205.765 88.98 205.855 89.12 205.965C89.28 206.085 89.42 206.225 89.59 206.325C89.6 206.325 89.6 206.325 89.61 206.335C89.62 206.335 89.62 206.345 89.63 206.345L139.87 234.775V285.065L43.67 229.705V60.135ZM244.75 229.705L148.58 285.075V234.775L219.8 194.115L244.75 179.875V229.705ZM297.2 139.625L253.49 164.795V114.995L278.85 100.395L297.21 89.825V139.625H297.2Z"/>
</svg>

# Opened Files
## File Name
database\migrations\0001_01_01_000000_create_users_table.php
## File Content
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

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
