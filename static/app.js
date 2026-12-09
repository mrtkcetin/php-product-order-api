async function loadProducts() {
    let list = document.getElementById("productList");
    if (!list) return

    try {
        const r = await fetch("api/products.php");
        if (!r.ok) throw new Error("HTTP error " + r.status);

        list.replaceChildren();

        const h3 = document.createElement("h3");
        h3.textContent = "Product List";

        list.appendChild(h3);

        const datas = await r.json();
        if (datas.length > 0) {
            for (const data of datas) {
                const parent = document.createElement("div");
                parent.setAttribute("role", "group");

                for (let i=0;i<Object.keys(data).length;i++) {
                    const child = document.createElement("button");
                    if (i>0) child.classList.add("secondary");
                    child.textContent = Object.values(data)[i];
                    parent.appendChild(child);
                };

                list.appendChild(parent);
            }
        } else {
            const newElement = document.createElement("p");
            newElement.textContent = "There is no active product";
            list.appendChild(newElement);
        }
    } catch (e) {
        console.error(e);
    };
};

async function createProduct(event) {
    event.preventDefault();
    
    let name  = document.getElementById("createProductName").value;
    let price = Number(document.getElementById("createProductPrice").value) || 0;
    let stock = Number(document.getElementById("createProductStock").value) || 0;

    const payload = {
        name:  name,
        price: price,
        stock: stock
    };

    let errorText = document.getElementById("createProductError");
    errorText.textContent = "";

    try {
        const r = await fetch("api/products.php", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(payload)});
        let data = await r.json();

        if (!r.ok) return errorText.textContent = data.error;

        loadProducts();
        errorText.textContent = data.success + ", Product ID: " + data.id;
        event.target.reset();
    } catch (e) {
        errorText.textContent = "Server unreachable";
        console.error(e);
    };
};

async function updateProduct(event) {
    event.preventDefault();
    
    let product_id = Number(document.getElementById("updateProductId").value) || 0;
    let name  = document.getElementById("updateProductName").value;
    let price = Number(document.getElementById("updateProductPrice").value) || 0;
    let stock = Number(document.getElementById("updateProductStock").value) || 0;

    const payload = {
        product_id: product_id,
        name:  name,
        price: price,
        stock: stock
    };

    let errorText = document.getElementById("updateProductError");
    errorText.textContent = "";

    try {
        const r = await fetch("api/products.php", {method:"PUT", headers:{"Content-Type":"application/json"}, body:JSON.stringify(payload)});
        let data = await r.json();

        if (!r.ok) return errorText.textContent = data.error;

        loadProducts();
        errorText.textContent = data.success;
        event.target.reset();
    } catch (e) {
        errorText.textContent = "Server unreachable";
        console.error(e);
    };
};

async function deleteProduct(event) {
    event.preventDefault();
    
    let product_id = Number(document.getElementById("deleteProductId").value) || 0;

    let errorText = document.getElementById("deleteProductError");
    errorText.textContent = "";

    try {
        const r = await fetch("api/products.php?product_id="+product_id, {method:"DELETE"});
        let data = await r.json();

        if (!r.ok) return errorText.textContent = data.error;

        loadProducts();
        errorText.textContent = data.success;
        event.target.reset();
    } catch (e) {
        errorText.textContent = "Server unreachable";
        console.error(e);
    };
};

async function loadOrders() {
    let list = document.getElementById("orderList");
    if (!list) return

    try {
        const r = await fetch("api/orders.php");
        if (!r.ok) throw new Error("HTTP error " + r.status);

        list.replaceChildren();

        const h3 = document.createElement("h3");
        h3.textContent = "Order List";

        list.appendChild(h3);

        const datas = await r.json();
        if (datas.length > 0) {
            for (const data of datas) {
                const parent = document.createElement("div");
                parent.setAttribute("role", "group");

                for (let i=0;i<Object.keys(data).length;i++) {
                    const child = document.createElement("button");
                    if (i>0) child.classList.add("secondary");
                    child.textContent = Object.values(data)[i];
                    parent.appendChild(child);
                };

                list.appendChild(parent);
            }
        } else {
            const newElement = document.createElement("p");
            newElement.textContent = "There is no active order";
            list.appendChild(newElement);
        }
    } catch (e) {
        console.error(e);
    };
};

async function createOrder(event) {
    event.preventDefault();
    
    let id = Number(document.getElementById("orderId").value) || 0;
    let quantity = Number(document.getElementById("orderQuantity").value) || 0;

    const payload = {
        product_id:  id,
        quantity: quantity
    };

    let errorText = document.getElementById("orderError");
    errorText.textContent = "";

    try {
        const r = await fetch("api/orders.php", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(payload)});
        let data = await r.json();

        if (!r.ok) return errorText.textContent = data.error;

        loadProducts();
        loadOrders();

        errorText.textContent = data.success + ", order ID: " + data.id + ", Total Price: " + data.totalprice;
        event.target.reset();
    } catch (e) {
        errorText.textContent = "Server unreachable";
        console.error(e);
    };
};