SELECT 
    b.brand, SUM(a.qty) AS total_sales
FROM 
    sales_transaction a
INNER JOIN master_items b ON a.item_code=b.item_code
GROUP BY b.brand
ORDER BY total_sales DESC