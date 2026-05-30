const Fruitlist = (props) => {
    return (
        <>
            <h2>Fruits</h2>
            <ul>
                {props.fruits.map((fruit, index) => (
                    <li key={index}>{fruit}</li>
                ))}
            </ul>
        </>
    );
}

export default Fruitlist;