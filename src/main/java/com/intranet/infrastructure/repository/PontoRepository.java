package com.intranet.infrastructure.repository;

import com.intranet.domain.model.Ponto;
import org.springframework.stereotype.Repository;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbEnhancedClient;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbTable;
import software.amazon.awssdk.enhanced.dynamodb.TableSchema;

import jakarta.annotation.PostConstruct;
import java.util.List;

@Repository
public class PontoRepository {

    private final DynamoDbEnhancedClient enhancedClient;
    private DynamoDbTable<Ponto> pontoTable;

    public PontoRepository(DynamoDbEnhancedClient enhancedClient) {
        this.enhancedClient = enhancedClient;
    }

    @PostConstruct
    public void init() {
        this.pontoTable = enhancedClient.table("pontos", TableSchema.fromBean(Ponto.class));
    }

    public void save(Ponto ponto) {
        pontoTable.putItem(ponto);
    }

    public Ponto findByUserName(String userName) {
        return pontoTable.getItem(r -> r.key(k -> k.partitionValue(userName)));
    }

    public List<Ponto> findAll() {
        return pontoTable.scan().items().stream().toList();
    }

    public void update(Ponto ponto) {
        pontoTable.updateItem(ponto);
    }
}
