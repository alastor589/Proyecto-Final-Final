<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panel Admin — Pixu Solutions</title>
  <link rel="icon" type="image/png" href="{{ asset('imagenes/favicon.png') }}" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg: #faf8fb;
      --bg-alt: #f4eff6;
      --primary: #a349a4;
      --primary-dark: #82377f;
      --accent: #a8643a;
      --text: #221a26;
      --muted: #6b6070;
      --border: #e4d9e6;
      --white: #ffffff;
      --pink-soft: #f3e6f4;
      --font-display: 'Cormorant Garamond', Georgia, serif;
      --font-body: 'Jost', sans-serif;
      --radius: 12px;
      --radius-lg: 18px;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: var(--font-body);
      background: var(--bg);
      color: var(--text);
      line-height: 1.6;
    }
    a { text-decoration: none; color: inherit; }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
      padding: 1rem 2.5rem;
      background: var(--white);
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      z-index: 50;
    }
    .topbar__brand {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .topbar__brand img {
      width: 44px;
      height: 44px;
      object-fit: contain;
    }
    .topbar__title {
      font-family: var(--font-display);
      font-size: 1.55rem;
      font-weight: 700;
      color: var(--primary);
    }
    .topbar__actions {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .container {
      max-width: 1240px;
      margin: 2rem auto;
      padding: 0 1.5rem 3rem;
    }

    .alert-status {
      background: var(--pink-soft);
      border: 1.5px solid var(--primary);
      color: var(--primary-dark);
      padding: 0.85rem 1.2rem;
      border-radius: var(--radius);
      margin-bottom: 1.5rem;
      font-weight: 500;
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.2rem;
      margin-bottom: 2rem;
    }
    .stat-card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 1.3rem 1.5rem;
    }
    .stat-card__label {
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--muted);
    }
    .stat-card__value {
      font-family: var(--font-display);
      font-size: 2.1rem;
      font-weight: 700;
      color: var(--primary);
      margin-top: 0.2rem;
    }

    .card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 1.6rem;
      margin-bottom: 2rem;
    }
    .card h2 {
      font-family: var(--font-display);
      font-size: 1.7rem;
      color: var(--primary);
      margin-bottom: 1rem;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
      gap: 0.9rem;
    }
    .form-grid__full {
      grid-column: 1 / -1;
    }
    .input, .select, .textarea {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.5px solid var(--border);
      border-radius: var(--radius);
      font-family: var(--font-body);
      font-size: 0.9rem;
      background: #fdfcfe;
      color: var(--text);
    }
    .input:focus, .select:focus, .textarea:focus {
      outline: none;
      border-color: var(--primary);
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
      padding: 0.65rem 1.25rem;
      border-radius: var(--radius);
      border: 1.5px solid transparent;
      font-family: var(--font-body);
      font-size: 0.82rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      cursor: pointer;
    }
    .btn--primary {
      background: var(--primary);
      color: var(--white);
    }
    .btn--primary:hover { background: var(--primary-dark); }
    .btn--outline {
      background: transparent;
      color: var(--primary);
      border-color: var(--primary);
    }
    .btn--outline:hover {
      background: var(--primary);
      color: var(--white);
    }
    .btn--ghost {
      background: transparent;
      color: var(--text);
      border-color: var(--border);
      text-transform: none;
    }
    .btn--danger {
      background: #fff5f5;
      color: #9b2c2c;
      border-color: #feb2b2;
    }
    .btn--sm {
      padding: 0.4rem 0.75rem;
      font-size: 0.75rem;
    }

    .table-wrap {
      overflow-x: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.88rem;
    }
    th, td {
      padding: 0.75rem 0.8rem;
      border-bottom: 1px solid var(--border);
      text-align: left;
      vertical-align: top;
    }
    th {
      background: var(--bg-alt);
      color: var(--primary-dark);
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }

    .badge {
      display: inline-block;
      padding: 0.2rem 0.6rem;
      border-radius: 999px;
      font-size: 0.74rem;
      font-weight: 600;
    }
    .badge--ok {
      background: #e6fffa;
      color: #234e52;
      border: 1px solid #81e6d9;
    }
    .badge--pending {
      background: var(--pink-soft);
      color: var(--primary-dark);
    }

    .inline-edit {
      display: none;
      margin-top: 0.6rem;
      padding-top: 0.6rem;
      border-top: 1px dashed var(--border);
    }
    .inline-edit.open {
      display: block;
    }
    .actions-row {
      display: flex;
      gap: 0.45rem;
      flex-wrap: wrap;
    }
  </style>
</head>
<body>

<header class="topbar">
  <div class="topbar__brand">
    <img src="{{ asset('imagenes/logo.png') }}" alt="Pixu Solutions">
    <div>
      <div class="topbar__title">Panel de Administración</div>
      <div style="font-size:0.78rem; color:var(--muted);">Pixu Solutions · {{ auth()->user()->name }}</div>
    </div>
  </div>
  <div class="topbar__actions">
    <a href="{{ route('home') }}" class="btn btn--outline btn--sm">Ver sitio público</a>
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
      @csrf
      <button type="submit" class="btn btn--ghost btn--sm">Salir</button>
    </form>
  </div>
</header>

<main class="container">
  @if(session('status'))
    <div class="alert-status">{{ session('status') }}</div>
  @endif

  @if($errors->any())
    <div class="alert-status" style="background:#fff5f5; border-color:#feb2b2; color:#9b2c2c;">
      @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
      @endforeach
    </div>
  @endif

  <section class="stats">
    <div class="stat-card">
      <div class="stat-card__label">Servicios activos</div>
      <div class="stat-card__value">{{ $services->count() }}</div>
    </div>
    <div class="stat-card">
      <div class="stat-card__label">Pedidos registrados</div>
      <div class="stat-card__value">{{ $orders->count() }}</div>
    </div>
    <div class="stat-card">
      <div class="stat-card__label">Sincronizados en Tryton</div>
      <div class="stat-card__value">{{ $orders->whereNotNull('tryton_sale_id')->count() }}</div>
    </div>
  </section>

  <!-- AGREGAR SERVICIO -->
  <section class="card">
    <h2>Agregar nuevo servicio</h2>
    <form method="POST" action="{{ route('admin.services.store') }}" class="form-grid">
      @csrf
      <div>
        <label style="font-size:0.78rem; font-weight:600; display:block; margin-bottom:0.3rem;">Categoría *</label>
        <select name="category" class="select" required>
          <option value="Diseño y Desarrollo Web">Diseño y Desarrollo Web</option>
          <option value="Cableado y Redes">Cableado y Redes</option>
          <option value="Software para Oficinas">Software para Oficinas</option>
        </select>
      </div>
      <div>
        <label style="font-size:0.78rem; font-weight:600; display:block; margin-bottom:0.3rem;">Nombre del servicio *</label>
        <input type="text" name="name" class="input" placeholder="Ej. Auditoría de seguridad WiFi" required>
      </div>
      <div>
        <label style="font-size:0.78rem; font-weight:600; display:block; margin-bottom:0.3rem;">Precio desde (MXN) *</label>
        <input type="number" step="0.01" min="0" name="price" class="input" placeholder="3500" required>
      </div>
      <div>
        <label style="font-size:0.78rem; font-weight:600; display:block; margin-bottom:0.3rem;">Ruta de imagen</label>
        <input type="text" name="image" class="input" value="imagenes/web.jpg" placeholder="imagenes/web.jpg">
      </div>
      <div class="form-grid__full">
        <label style="font-size:0.78rem; font-weight:600; display:block; margin-bottom:0.3rem;">Descripción *</label>
        <textarea name="description" rows="2" class="textarea" placeholder="Describe qué incluye el servicio..." required></textarea>
      </div>
      <div class="form-grid__full">
        <button type="submit" class="btn btn--primary">Guardar servicio</button>
      </div>
    </form>
  </section>

  <!-- CATÁLOGO DE SERVICIOS -->
  <section class="card">
    <h2>Catálogo de servicios</h2>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Servicio</th>
            <th>Categoría</th>
            <th>Precio desde</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($services as $service)
            <tr>
              <td>
                <strong>{{ $service->name }}</strong>
                <div style="font-size:0.8rem; color:var(--muted);">{{ $service->description }}</div>

                <form method="POST" action="{{ route('admin.services.update', $service) }}" class="inline-edit" id="edit-form-{{ $service->id }}">
                  @csrf
                  @method('PUT')
                  <div class="form-grid" style="margin-top:0.4rem;">
                    <select name="category" class="select" required>
                      <option value="Diseño y Desarrollo Web" @selected($service->category === 'Diseño y Desarrollo Web')>Diseño y Desarrollo Web</option>
                      <option value="Cableado y Redes" @selected($service->category === 'Cableado y Redes')>Cableado y Redes</option>
                      <option value="Software para Oficinas" @selected($service->category === 'Software para Oficinas')>Software para Oficinas</option>
                    </select>
                    <input type="text" name="name" class="input" value="{{ $service->name }}" required>
                    <input type="number" step="0.01" min="0" name="price" class="input" value="{{ $service->price }}" required>
                    <input type="text" name="description" class="input" value="{{ $service->description }}" required>
                  </div>
                  <div style="margin-top:0.5rem;">
                    <button type="submit" class="btn btn--primary btn--sm">Actualizar</button>
                  </div>
                </form>
              </td>
              <td>{{ $service->category }}</td>
              <td><strong>${{ number_format($service->price, 2) }}</strong> MXN</td>
              <td>
                <div class="actions-row">
                  <button type="button" class="btn btn--outline btn--sm" onclick="document.getElementById('edit-form-{{ $service->id }}').classList.toggle('open')">Editar</button>
                  <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('¿Eliminar este servicio?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--danger btn--sm">Eliminar</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" style="text-align:center; color:var(--muted);">No hay servicios registrados todavía.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <!-- PEDIDOS DE CLIENTES -->
  <section class="card">
    <h2>Pedidos recibidos</h2>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Cliente</th>
            <th>Contacto y ubicación</th>
            <th>Servicios</th>
            <th>Total</th>
            <th>Pago</th>
            <th>Tryton</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $order)
            <tr>
              <td>#{{ $order->id }}</td>
              <td>
                <strong>{{ $order->user->name ?? 'Cliente' }}</strong>
                <div style="font-size:0.78rem; color:var(--muted);">{{ $order->created_at?->format('d/m/Y H:i') }}</div>
              </td>
              <td>
                <div>{{ $order->phone }}</div>
                <div style="font-size:0.8rem; color:var(--muted);">{{ $order->address }}{{ $order->city ? ', ' . $order->city : '' }}</div>
                @if($order->preferred_date || $order->preferred_time)
                  <div style="font-size:0.76rem; color:var(--accent);">{{ $order->preferred_date }} {{ $order->preferred_time }}</div>
                @endif
              </td>
              <td>
                @if(is_array($order->items))
                  @foreach($order->items as $item)
                    <div style="font-size:0.82rem;">• {{ $item['name'] ?? 'Servicio' }} <small style="color:var(--muted);">({{ $item['note'] ?? '' }})</small></div>
                  @endforeach
                @endif
              </td>
              <td><strong>${{ number_format($order->total, 2) }}</strong> MXN</td>
              <td>{{ $order->payment_method }}</td>
              <td>
                @if($order->tryton_sale_id)
                  <span class="badge badge--ok">Venta #{{ $order->tryton_sale_id }}</span>
                @else
                  <span class="badge badge--pending">Pendiente / Local</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center; color:var(--muted);">Aún no se han registrado pedidos.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</main>

</body>
</html>