package com.intranet.infrastructure.config;

import com.intranet.domain.model.User;
import com.intranet.infrastructure.repository.UserRepository;
import org.springframework.boot.CommandLineRunner;
import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;
import software.amazon.awssdk.services.dynamodb.DynamoDbClient;
import software.amazon.awssdk.services.dynamodb.model.*;

import java.time.LocalDateTime;
import java.time.format.DateTimeFormatter;
import java.util.HashMap;
import java.util.Map;
import java.util.UUID;

@Configuration
public class DataInitializer {

    @Bean
    public CommandLineRunner initData(UserRepository userRepository, DynamoDbClient dynamoDbClient) {
        return args -> {
            try {
                // Ensure tables exist
                createTableIfNotExists(dynamoDbClient, "users", "userName");
                createTableIfNotExists(dynamoDbClient, "chamados", "idCham");
                createTableIfNotExists(dynamoDbClient, "pedidos_financeiros", "id");
                createTableIfNotExists(dynamoDbClient, "solicitacoes_rh", "id");
                createTableIfNotExists(dynamoDbClient, "vendas", "id");
                createTableIfNotExists(dynamoDbClient, "registros_ponto", "id");
                createTableIfNotExists(dynamoDbClient, "pontos", "userName");
                createTableIfNotExists(dynamoDbClient, "estoque", "id");

                // SEED DATA
                seedUsers(userRepository);
                seedTickets(dynamoDbClient);
                seedSales(dynamoDbClient);
                seedAttendance(dynamoDbClient);
                seedInventory(dynamoDbClient);
                seedPoints(dynamoDbClient);

                System.out.println(">>> Inicialização de dados fictícios concluída com sucesso!");

            } catch (Exception e) {
                System.err.println("Erro ao inicializar dados no DynamoDB: " + e.getMessage());
                e.printStackTrace();
            }
        };
    }

    private void seedUsers(UserRepository userRepository) {
        if (userRepository.findByUserName("admin") == null) {
            User admin = new User();
            admin.setUserName("admin");
            admin.setPassword("admin123");
            admin.setRealName("Administrador Sistema");
            admin.setIdPerm(0);
            admin.setIdUnidade(1);
            admin.setAtivo(true);
            userRepository.save(admin);
        }
        if (userRepository.findByUserName("vendedor") == null) {
            User seller = new User();
            seller.setUserName("vendedor");
            seller.setPassword("vendedor123");
            seller.setRealName("João Vendedor");
            seller.setIdPerm(6);
            seller.setIdUnidade(1);
            seller.setAtivo(true);
            userRepository.save(seller);
        }
        if (userRepository.findByUserName("tecnico") == null) {
            User tech = new User();
            tech.setUserName("tecnico");
            tech.setPassword("tecnico123");
            tech.setRealName("Suporte Técnico");
            tech.setIdPerm(5);
            tech.setIdUnidade(1);
            tech.setAtivo(true);
            userRepository.save(tech);
        }
    }

    private void seedTickets(DynamoDbClient client) {
        if (getTableItemCount(client, "chamados") == 0) {
            putItem(client, "chamados", Map.of(
                "idCham", AttributeValue.builder().s(UUID.randomUUID().toString()).build(),
                "topico", AttributeValue.builder().s("Monitor").build(),
                "assunto", AttributeValue.builder().s("Piscando").build(),
                "descric", AttributeValue.builder().s("O monitor secundário não para de piscar.").build(),
                "cliente", AttributeValue.builder().s("João Vendedor").build(),
                "status", AttributeValue.builder().s("Pendente").build(),
                "dataAbertura", AttributeValue.builder().s("25/05/2026 09:00").build()
            ));
            putItem(client, "chamados", Map.of(
                "idCham", AttributeValue.builder().s(UUID.randomUUID().toString()).build(),
                "topico", AttributeValue.builder().s("Easy Work").build(),
                "assunto", AttributeValue.builder().s("Lentidão").build(),
                "descric", AttributeValue.builder().s("Software demorando muito para abrir fichas.").build(),
                "cliente", AttributeValue.builder().s("Maria Financeiro").build(),
                "status", AttributeValue.builder().s("Em andamento").build(),
                "tecnico", AttributeValue.builder().s("Suporte Técnico").build(),
                "dataAbertura", AttributeValue.builder().s("25/05/2026 10:30").build()
            ));
        }
    }

    private void seedSales(DynamoDbClient client) {
        if (getTableItemCount(client, "vendas") == 0) {
            putItem(client, "vendas", Map.of(
                "id", AttributeValue.builder().s(UUID.randomUUID().toString()).build(),
                "vendedor", AttributeValue.builder().s("vendedor").build(),
                "cliente", AttributeValue.builder().s("Clinica Odonto Top").build(),
                "produto", AttributeValue.builder().s("Licença Easy Print Gold").build(),
                "valor", AttributeValue.builder().n("1200.00").build(),
                "quantidade", AttributeValue.builder().n("1").build(),
                "status", AttributeValue.builder().s("Realizada").build(),
                "dataVenda", AttributeValue.builder().s("25/05/2026").build()
            ));
        }
    }

    private void seedAttendance(DynamoDbClient client) {
        if (getTableItemCount(client, "registros_ponto") == 0) {
            putItem(client, "registros_ponto", Map.of(
                "id", AttributeValue.builder().s(UUID.randomUUID().toString()).build(),
                "userName", AttributeValue.builder().s("vendedor").build(),
                "realName", AttributeValue.builder().s("João Vendedor").build(),
                "tipo", AttributeValue.builder().s("ENTRADA").build(),
                "dataHora", AttributeValue.builder().s("25/05/2026 08:02:15").build()
            ));
        }
    }

    private void seedInventory(DynamoDbClient client) {
        if (getTableItemCount(client, "estoque") == 0) {
            putItem(client, "estoque", Map.of(
                "id", AttributeValue.builder().s(UUID.randomUUID().toString()).build(),
                "nome", AttributeValue.builder().s("Monitor Dell 24'").build(),
                "descricao", AttributeValue.builder().s("Monitor Full HD IPS").build(),
                "quantidade", AttributeValue.builder().n("15").build(),
                "preco", AttributeValue.builder().n("850.00").build()
            ));
            putItem(client, "estoque", Map.of(
                "id", AttributeValue.builder().s(UUID.randomUUID().toString()).build(),
                "nome", AttributeValue.builder().s("Mouse Logi M185").build(),
                "descricao", AttributeValue.builder().s("Mouse Sem Fio Cinza").build(),
                "quantidade", AttributeValue.builder().n("4").build(),
                "preco", AttributeValue.builder().n("65.00").build()
            ));
        }
    }

    private void seedPoints(DynamoDbClient client) {
        if (getTableItemCount(client, "pontos") == 0) {
            putItem(client, "pontos", Map.of(
                "userName", AttributeValue.builder().s("vendedor").build(),
                "totalPontos", AttributeValue.builder().n("350").build(),
                "lastUpdate", AttributeValue.builder().s("25/05/2026 18:00").build()
            ));
            putItem(client, "pontos", Map.of(
                "userName", AttributeValue.builder().s("tecnico").build(),
                "totalPontos", AttributeValue.builder().n("420").build(),
                "lastUpdate", AttributeValue.builder().s("25/05/2026 17:30").build()
            ));
        }
    }

    private void putItem(DynamoDbClient client, String tableName, Map<String, AttributeValue> item) {
        client.putItem(PutItemRequest.builder().tableName(tableName).item(item).build());
    }

    private long getTableItemCount(DynamoDbClient client, String tableName) {
        return client.scan(ScanRequest.builder().tableName(tableName).limit(1).build()).count();
    }

    private void createTableIfNotExists(DynamoDbClient client, String tableName, String partitionKey) {
        try {
            client.describeTable(DescribeTableRequest.builder().tableName(tableName).build());
        } catch (ResourceNotFoundException e) {
            System.out.println("Criando tabela " + tableName + " no DynamoDB...");
            client.createTable(CreateTableRequest.builder()
                    .tableName(tableName)
                    .keySchema(KeySchemaElement.builder().attributeName(partitionKey).keyType(KeyType.HASH).build())
                    .attributeDefinitions(AttributeDefinition.builder().attributeName(partitionKey).attributeType(ScalarAttributeType.S).build())
                    .provisionedThroughput(ProvisionedThroughput.builder().readCapacityUnits(5L).writeCapacityUnits(5L).build())
                    .build());
        }
    }
}
