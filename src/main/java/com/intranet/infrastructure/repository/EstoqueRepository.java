package com.intranet.infrastructure.repository;

import com.intranet.domain.model.Produto;
import org.springframework.stereotype.Repository;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbEnhancedClient;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbTable;
import software.amazon.awssdk.enhanced.dynamodb.TableSchema;

import jakarta.annotation.PostConstruct;
import java.util.List;

@Repository
public class EstoqueRepository {

    private final DynamoDbEnhancedClient enhancedClient;
    private DynamoDbTable<Produto> produtoTable;

    public EstoqueRepository(DynamoDbEnhancedClient enhancedClient) {
        this.enhancedClient = enhancedClient;
    }

    @PostConstruct
    public void init() {
        this.produtoTable = enhancedClient.table("estoque", TableSchema.fromBean(Produto.class));
    }

    public void save(Produto produto) {
        produtoTable.putItem(produto);
    }

    public List<Produto> findAll() {
        return produtoTable.scan().items().stream().toList();
    }

    public Produto findById(String id) {
        return produtoTable.getItem(r -> r.key(k -> k.partitionValue(id)));
    }

    public void delete(String id) {
        produtoTable.deleteItem(r -> r.key(k -> k.partitionValue(id)));
    }

    public void update(Produto produto) {
        produtoTable.updateItem(produto);
    }
}
