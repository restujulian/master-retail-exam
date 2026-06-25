SELECT 
    item_code, SUM(qty) AS total_sales
FROM 
    sales_transaction
GROUP BY item_code
ORDER BY total_sales DESC
LIMIT 10