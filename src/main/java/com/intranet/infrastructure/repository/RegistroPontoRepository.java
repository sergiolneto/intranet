package com.intranet.infrastructure.repository;

import com.intranet.domain.model.RegistroPonto;
import org.springframework.stereotype.Repository;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbEnhancedClient;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbTable;
import software.amazon.awssdk.enhanced.dynamodb.TableSchema;

import jakarta.annotation.PostConstruct;
import java.util.List;

@Repository
public class RegistroPontoRepository {

    private final DynamoDbEnhancedClient enhancedClient;
    private DynamoDbTable<RegistroPonto> pontoTable;

    public RegistroPontoRepository(DynamoDbEnhancedClient enhancedClient) {
        this.enhancedClient = enhancedClient;
    }

    @PostConstruct
    public void init() {
        this.pontoTable = enhancedClient.table("registros_ponto", TableSchema.fromBean(RegistroPonto.class));
    }

    public void save(RegistroPonto registro) {
        pontoTable.putItem(registro);
    }

    public List<RegistroPonto> findAll() {
        return pontoTable.scan().items().stream().toList();
    }

    public List<RegistroPonto> findByUserName(String userName) {
        return pontoTable.scan().items().stream()
                .filter(r -> userName.equals(r.getUserName()))
                .toList();
    }
}
