<?php
include 'includes/header.php'; 
?>

<h2 class="mb-4" style="color: #ff7a45;">
    <i class="bi bi-geo-alt"></i> Contáctanos
</h2>

<div class="row g-4 mb-5">
    <!-- Formulario de contacto -->
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-body p-4">
                <h4 class="mb-3"><i class="bi bi-envelope"></i> Envíanos un mensaje</h4>
                <form action="guardar_contacto.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Tu nombre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="tu@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Teléfono</label>
                        <input type="tel" name="telefono" class="form-control" placeholder="300 123 4567">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mensaje</label>
                        <textarea name="mensaje" class="form-control" rows="4"
                                  placeholder="¿Cómo podemos ayudarte?" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-send"></i> Enviar mensaje
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Info de contacto -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-body p-4">
                <h4 class="mb-3"><i class="bi bi-telephone"></i> Información de contacto</h4>
                <p><i class="bi bi-telephone-fill text-primary me-2"></i> <strong>Teléfono:</strong> 602 123 4567</p>
                <p><i class="bi bi-whatsapp text-success me-2"></i> <strong>WhatsApp:</strong> +57 300 123 4567</p>
                <p><i class="bi bi-envelope-fill text-primary me-2"></i> <strong>Email:</strong> info@petcareconnect.co</p>
                <p><i class="bi bi-clock-fill text-primary me-2"></i> <strong>Horario:</strong> Lun-Sáb 8am - 6pm</p>
            </div>
        </div>
    </div>
</div>

<!-- Sección "Nuestras Tiendas" con 3 sedes en Cali según el PDF -->
<h3 class="mb-4" style="color: #ff7a45;">
    <i class="bi bi-shop"></i> Nuestras Tiendas en Cali
</h3>

<div class="row g-4">
    <!-- Sede La Base -->
    <div class="col-md-4">
        <div class="card shadow h-100">
            <div class="card-body p-4 text-center">
                <div class="mb-3" style="font-size: 3rem;">🏪</div>
                <h5 class="fw-bold" style="color: #ff7a45;">Sede La Base</h5>
                <p class="text-muted">
                    <i class="bi bi-geo-alt-fill me-1"></i>
                    Calle 56 #8A-40, Cali, Valle del Cauca
                </p>
                <p class="small"><i class="bi bi-clock me-1"></i> Lun-Sáb: 8am - 6pm</p>
                <p class="small"><i class="bi bi-telephone me-1"></i> 602 111 2233</p>
                <!-- CORRECCIÓN: enlace Google Maps con formato correcto según el PDF -->
                <a href="https://www.google.com/maps/search/?api=1&query=Calle+56+%23+8A-40,+Cali"
                   target="_blank" rel="noopener" class="btn btn-primary w-100">
                    <i class="bi bi-map"></i> Cómo llegar
                </a>
            </div>
        </div>
    </div>

    <!-- Sede Chapinero -->
    <div class="col-md-4">
        <div class="card shadow h-100">
            <div class="card-body p-4 text-center">
                <div class="mb-3" style="font-size: 3rem;">🏬</div>
                <h5 class="fw-bold" style="color: #ff7a45;">Sede Chapinero</h5>
                <p class="text-muted">
                    <i class="bi bi-geo-alt-fill me-1"></i>
                    Carrera 15 #34A-25, Cali, Valle del Cauca
                </p>
                <p class="small"><i class="bi bi-clock me-1"></i> Lun-Sáb: 8am - 7pm</p>
                <p class="small"><i class="bi bi-telephone me-1"></i> 602 222 3344</p>
                <a href="https://www.google.com/maps/search/?api=1&query=Carrera+15+%23+34A-25,+Cali"
                   target="_blank" rel="noopener" class="btn btn-primary w-100">
                    <i class="bi bi-map"></i> Cómo llegar
                </a>
            </div>
        </div>
    </div>

    <!-- Sede Villacolombia -->
    <div class="col-md-4">
        <div class="card shadow h-100">
            <div class="card-body p-4 text-center">
                <div class="mb-3" style="font-size: 3rem;">🏢</div>
                <h5 class="fw-bold" style="color: #ff7a45;">Sede Villacolombia</h5>
                <p class="text-muted">
                    <i class="bi bi-geo-alt-fill me-1"></i>
                    Carrera 15 #52-05, Cali, Valle del Cauca
                </p>
                <p class="small"><i class="bi bi-clock me-1"></i> Lun-Sáb: 9am - 6pm</p>
                <p class="small"><i class="bi bi-telephone me-1"></i> 602 333 4455</p>
                <a href="https://www.google.com/maps/search/?api=1&query=Carrera+15+%23+52-05,+Cali"
                   target="_blank" rel="noopener" class="btn btn-primary w-100">
                    <i class="bi bi-map"></i> Cómo llegar
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
