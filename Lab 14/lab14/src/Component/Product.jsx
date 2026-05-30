import { useParams } from 'react-router-dom';

const dummyProducts = [
  { id: "1", name: "Wireless Headphones", price: "$99.99", stock: "In Stock" },
  { id: "42", name: "Gaming Keyboard", price: "$129.50", stock: "Low Stock" }
];

export default function Product() {
  const { productId } = useParams();
  const product = dummyProducts.find((p) => p.id === productId);

  if (!product) {
    return <h3>Product Not Found</h3>;
  }

  return (
    <div style={{ border: '1px solid black', padding: '15px', width: '250px' }}>
      <h3>{product.name}</h3>
      <p><strong>Price:</strong> {product.price}</p>
      <p><strong>Status:</strong> {product.stock}</p>
    </div>
  );
}