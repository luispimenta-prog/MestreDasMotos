<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão - Oficina de Motos</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/umd/lucide.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            min-height: 100vh;
            color: #fff;
        }

        .header {
            background: rgba(30, 41, 59, 0.5);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #334155;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .header-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo svg {
            color: #f97316;
        }

        .tabs {
            display: flex;
            gap: 0.5rem;
        }

        .tab-btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tab-btn.active {
            background: #f97316;
            color: white;
        }

        .tab-btn:not(.active) {
            background: #334155;
            color: #cbd5e1;
        }

        .tab-btn:not(.active):hover {
            background: #475569;
        }

        .main {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .alert {
            background: rgba(127, 29, 29, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.5);
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .alert-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #fca5a5;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .alert-list {
            color: #fca5a5;
            font-size: 0.875rem;
            list-style: none;
        }

        .search-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .search-input-wrapper {
            flex: 1;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 0.5rem;
            color: white;
            font-size: 1rem;
        }

        .search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .add-btn {
            padding: 0.75rem 1.5rem;
            background: #f97316;
            border: none;
            border-radius: 0.5rem;
            color: white;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.2s;
        }

        .add-btn:hover {
            background: #ea580c;
        }

        .grid {
            display: grid;
            gap: 1rem;
        }

        .card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 0.5rem;
            padding: 1.5rem;
            transition: border-color 0.2s;
        }

        .card:hover {
            border-color: rgba(249, 115, 22, 0.5);
        }

        .card.low-stock {
            border-color: rgba(239, 68, 68, 0.5);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
        }

        .icon-btn {
            padding: 0.5rem;
            background: #334155;
            border: none;
            border-radius: 0.5rem;
            color: #cbd5e1;
            cursor: pointer;
            transition: background 0.2s;
        }

        .icon-btn:hover {
            background: #475569;
        }

        .icon-btn.delete:hover {
            background: #dc2626;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-pendente {
            background: #fef3c7;
            color: #92400e;
        }

        .status-andamento {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-concluido {
            background: #d1fae5;
            color: #065f46;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            z-index: 50;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 0.75rem;
            padding: 1.5rem;
            max-width: 28rem;
            width: 100%;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            color: #cbd5e1;
            margin-bottom: 0.5rem;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 0.5rem 1rem;
            background: #334155;
            border: 1px solid #475569;
            border-radius: 0.5rem;
            color: white;
            font-size: 1rem;
        }

        .form-textarea {
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .modal-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .btn {
            flex: 1;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-cancel {
            background: #334155;
            color: white;
        }

        .btn-cancel:hover {
            background: #475569;
        }

        .btn-submit {
            background: #f97316;
            color: white;
        }

        .btn-submit:hover {
            background: #ea580c;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 0;
            color: #94a3b8;
        }

        .empty-state svg {
            opacity: 0.5;
            margin: 0 auto 1rem;
        }

        .inventory-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 0.75rem;
        }

        .inventory-item {
            display: flex;
            flex-direction: column;
        }

        .inventory-label {
            color: #64748b;
            font-size: 0.875rem;
        }

        .inventory-value {
            font-size: 1.5rem;
            font-weight: bold;
            margin-top: 0.25rem;
        }

        .inventory-value.low {
            color: #f87171;
        }

        .inventory-value.price {
            color: #fb923c;
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i data-lucide="wrench" width="32" height="32"></i>
                <h1>Oficina Mecânica</h1>
            </div>
            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('orders')">
                    <i data-lucide="file-text" width="20" height="20"></i>
                    Ordens de Serviço
                </button>
                <button class="tab-btn" onclick="switchTab('inventory')">
                    <i data-lucide="package" width="20" height="20"></i>
                    Estoque
                </button>
            </div>
        </div>
    </header>

    <main class="main">
        <div id="lowStockAlert" class="alert hidden">
            <div class="alert-title">
                <i data-lucide="alert-circle" width="20" height="20"></i>
                Alerta de Estoque Baixo
            </div>
            <ul class="alert-list" id="lowStockList"></ul>
        </div>

        <div class="search-bar">
            <div class="search-input-wrapper">
                <i class="search-icon" data-lucide="search" width="20" height="20"></i>
                <input type="text" id="searchInput" class="search-input" placeholder="Buscar...">
            </div>
            <button class="add-btn" onclick="openModal()">
                <i data-lucide="plus" width="20" height="20"></i>
                <span id="addBtnText">Nova Ordem</span>
            </button>
        </div>

        <div id="ordersTab" class="grid"></div>
        <div id="inventoryTab" class="grid hidden"></div>
    </main>

    <div id="modal" class="modal">
        <div class="modal-content">
            <h2 class="modal-title" id="modalTitle">Adicionar Ordem de Serviço</h2>
            
            <div id="orderForm" class="hidden">
                <div class="form-group">
                    <label class="form-label">Cliente</label>
                    <input type="text" id="cliente" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Moto</label>
                    <input type="text" id="moto" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Placa</label>
                    <input type="text" id="placa" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Serviço</label>
                    <textarea id="servico" class="form-textarea" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Valor (R$)</label>
                    <input type="number" id="valor" class="form-input" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select id="status" class="form-select">
                        <option value="pendente">Pendente</option>
                        <option value="andamento">Em Andamento</option>
                        <option value="concluido">Concluído</option>
                    </select>
                </div>
            </div>

            <div id="inventoryForm" class="hidden">
                <div class="form-group">
                    <label class="form-label">Nome do Item</label>
                    <input type="text" id="nome" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Código</label>
                    <input type="text" id="codigo" class="form-input">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Quantidade</label>
                        <input type="number" id="quantidade" class="form-input" min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mínimo</label>
                        <input type="number" id="minimo" class="form-input" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Preço (R$)</label>
                    <input type="number" id="preco" class="form-input" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Categoria</label>
                    <select id="categoria" class="form-select">
                        <option value="pecas">Peças</option>
                        <option value="oleo">Óleo e Lubrificantes</option>
                        <option value="pneus">Pneus</option>
                        <option value="acessorios">Acessórios</option>
                        <option value="ferramentas">Ferramentas</option>
                    </select>
                </div>
            </div>

            <div class="modal-actions">
                <button class="btn btn-cancel" onclick="closeModal()">Cancelar</button>
                <button class="btn btn-submit" onclick="saveItem()">Salvar</button>
            </div>
        </div>
    </div>

    <script>
        let currentTab = 'orders';
        let orders = JSON.parse(localStorage.getItem('orders') || '[]');
        let inventory = JSON.parse(localStorage.getItem('inventory') || '[]');
        let editingId = null;

        function switchTab(tab) {
            currentTab = tab;
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            event.target.closest('.tab-btn').classList.add('active');
            
            document.getElementById('ordersTab').classList.toggle('hidden', tab !== 'orders');
            document.getElementById('inventoryTab').classList.toggle('hidden', tab !== 'inventory');
            
            document.getElementById('addBtnText').textContent = tab === 'orders' ? 'Nova Ordem' : 'Novo Item';
            document.getElementById('searchInput').placeholder = tab === 'orders' 
                ? 'Buscar por cliente, moto ou placa...' 
                : 'Buscar por nome ou código...';
            
            render();
            checkLowStock();
        }

        function openModal(item = null) {
            editingId = item ? item.id : null;
            const isOrder = currentTab === 'orders';
            
            document.getElementById('modalTitle').textContent = 
                (editingId ? 'Editar' : 'Adicionar') + (isOrder ? ' Ordem de Serviço' : ' Item do Estoque');
            
            document.getElementById('orderForm').classList.toggle('hidden', !isOrder);
            document.getElementById('inventoryForm').classList.toggle('hidden', isOrder);
            
            if (item) {
                if (isOrder) {
                    document.getElementById('cliente').value = item.cliente || '';
                    document.getElementById('moto').value = item.moto || '';
                    document.getElementById('placa').value = item.placa || '';
                    document.getElementById('servico').value = item.servico || '';
                    document.getElementById('valor').value = item.valor || '';
                    document.getElementById('status').value = item.status || 'pendente';
                } else {
                    document.getElementById('nome').value = item.nome || '';
                    document.getElementById('codigo').value = item.codigo || '';
                    document.getElementById('quantidade').value = item.quantidade || '';
                    document.getElementById('minimo').value = item.minimo || '';
                    document.getElementById('preco').value = item.preco || '';
                    document.getElementById('categoria').value = item.categoria || 'pecas';
                }
            } else {
                document.querySelectorAll('.form-input, .form-textarea, .form-select').forEach(el => el.value = '');
                if (!isOrder) document.getElementById('categoria').value = 'pecas';
                if (isOrder) document.getElementById('status').value = 'pendente';
            }
            
            document.getElementById('modal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('modal').classList.remove('active');
            editingId = null;
        }

        function saveItem() {
            if (currentTab === 'orders') {
                const order = {
                    id: editingId || Date.now(),
                    cliente: document.getElementById('cliente').value,
                    moto: document.getElementById('moto').value,
                    placa: document.getElementById('placa').value,
                    servico: document.getElementById('servico').value,
                    valor: document.getElementById('valor').value,
                    status: document.getElementById('status').value,
                    data: editingId ? orders.find(o => o.id === editingId).data : new Date().toLocaleDateString('pt-BR')
                };
                
                if (editingId) {
                    orders = orders.map(o => o.id === editingId ? order : o);
                } else {
                    orders.push(order);
                }
                
                localStorage.setItem('orders', JSON.stringify(orders));
            } else {
                const item = {
                    id: editingId || Date.now(),
                    nome: document.getElementById('nome').value,
                    codigo: document.getElementById('codigo').value,
                    quantidade: parseInt(document.getElementById('quantidade').value) || 0,
                    minimo: parseInt(document.getElementById('minimo').value) || 0,
                    preco: document.getElementById('preco').value,
                    categoria: document.getElementById('categoria').value
                };
                
                if (editingId) {
                    inventory = inventory.map(i => i.id === editingId ? item : i);
                } else {
                    inventory.push(item);
                }
                
                localStorage.setItem('inventory', JSON.stringify(inventory));
            }
            
            closeModal();
            render();
            checkLowStock();
        }

        function deleteItem(id) {
            if (!confirm('Deseja realmente excluir este item?')) return;
            
            if (currentTab === 'orders') {
                orders = orders.filter(o => o.id !== id);
                localStorage.setItem('orders', JSON.stringify(orders));
            } else {
                inventory = inventory.filter(i => i.id !== id);
                localStorage.setItem('inventory', JSON.stringify(inventory));
            }
            
            render();
            checkLowStock();
        }

        function checkLowStock() {
            const lowStock = inventory.filter(item => item.quantidade <= item.minimo);
            const alert = document.getElementById('lowStockAlert');
            const list = document.getElementById('lowStockList');
            
            if (currentTab === 'inventory' && lowStock.length > 0) {
                alert.classList.remove('hidden');
                list.innerHTML = lowStock.map(item => 
                    `<li>• ${item.nome} - Quantidade: ${item.quantidade} (Mínimo: ${item.minimo})</li>`
                ).join('');
            } else {
                alert.classList.add('hidden');
            }
        }

        function render() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            
            if (currentTab === 'orders') {
                const filtered = orders.filter(o => 
                    o.cliente.toLowerCase().includes(searchTerm) ||
                    o.moto.toLowerCase().includes(searchTerm) ||
                    o.placa.toLowerCase().includes(searchTerm)
                );
                
                const container = document.getElementById('ordersTab');
                
                if (filtered.length === 0) {
                    container.innerHTML = `
                        <div class="empty-state">
                            <i data-lucide="file-text" width="64" height="64"></i>
                            <p>Nenhuma ordem de serviço encontrada</p>
                        </div>
                    `;
                } else {
                    container.innerHTML = filtered.map(order => `
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.25rem;">${order.cliente}</h3>
                                    <p style="color: #94a3b8;">${order.moto} - ${order.placa}</p>
                                </div>
                                <div class="card-actions">
                                    <button class="icon-btn" onclick='openModal(${JSON.stringify(order)})'>
                                        <i data-lucide="edit-2" width="16" height="16"></i>
                                    </button>
                                    <button class="icon-btn delete" onclick="deleteItem(${order.id})">
                                        <i data-lucide="trash-2" width="16" height="16"></i>
                                    </button>
                                </div>
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <p style="color: #cbd5e1; margin-bottom: 0.5rem;"><span style="color: #64748b;">Serviço:</span> ${order.servico}</p>
                                <p style="color: #cbd5e1; margin-bottom: 0.5rem;"><span style="color: #64748b;">Valor:</span> R$ ${order.valor}</p>
                                <p style="color: #cbd5e1;"><span style="color: #64748b;">Data:</span> ${order.data}</p>
                            </div>
                            <div class="status-badge status-${order.status}">
                                <i data-lucide="${order.status === 'concluido' ? 'check-circle' : order.status === 'andamento' ? 'wrench' : 'clock'}" width="16" height="16"></i>
                                ${order.status.charAt(0).toUpperCase() + order.status.slice(1)}
                            </div>
                        </div>
                    `).join('');
                }
            } else {
                const filtered = inventory.filter(i => 
                    i.nome.toLowerCase().includes(searchTerm) ||
                    i.codigo.toLowerCase().includes(searchTerm)
                );
                
                const container = document.getElementById('inventoryTab');
                
                if (filtered.length === 0) {
                    container.innerHTML = `
                        <div class="empty-state">
                            <i data-lucide="package" width="64" height="64"></i>
                            <p>Nenhum item no estoque</p>
                        </div>
                    `;
                } else {
                    container.innerHTML = filtered.map(item => `
                        <div class="card ${item.quantidade <= item.minimo ? 'low-stock' : ''}">
                            <div class="card-header">
                                <div style="flex: 1;">
                                    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.25rem;">${item.nome}</h3>
                                    <p style="color: #94a3b8;">Código: ${item.codigo}</p>
                                </div>
                                <div class="card-actions">
                                    <button class="icon-btn" onclick='openModal(${JSON.stringify(item)})'>
                                        <i data-lucide="edit-2" width="16" height="16"></i>
                                    </button>
                                    <button class="icon-btn delete" onclick="deleteItem(${item.id})">
                                        <i data-lucide="trash-2" width="16" height="16"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="inventory-grid">
                                <div class="inventory-item">
                                    <span class="inventory-label">Quantidade</span>
                                    <span class="inventory-value ${item.quantidade <= item.minimo ? 'low' : ''}">${item.quantidade}</span>
                                </div>
                                <div class="inventory-item">
                                    <span class="inventory-label">Estoque Mínimo</span>
                                    <span class="inventory-value">${item.minimo}</span>
                                </div>
                                <div class="inventory-item">
                                    <span class="inventory-label">Preço</span>
                                    <span class="inventory-value price">R$ ${item.preco}</span>
                                </div>
                                <div class="inventory-item">
                                    <span class="inventory-label">Categoria</span>
                                    <span class="inventory-value" style="font-size: 1.125rem;">${item.categoria.charAt(0).toUpperCase() + item.categoria.slice(1)}</span>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }
            }
            
            lucide.createIcons();
        }

        document.getElementById('searchInput').addEventListener('input', render);
        document.getElementById('modal').addEventListener('click', (e) => {
            if (e.target.id === 'modal') closeModal();
        });

        render();
        checkLowStock();
        lucide.createIcons();
    </script>
</body>
</html>