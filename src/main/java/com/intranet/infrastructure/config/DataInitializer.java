package com.intranet.infrastructure.config;

import com.intranet.domain.model.User;
import com.intranet.infrastructure.repository.UserRepository;
import org.springframework.boot.CommandLineRunner;
import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;
import software.amazon.awssdk.services.dynamodb.DynamoDbClient;
import software.amazon.awssdk.services.dynamodb.model.*;

@Configuration
public class DataInitializer {

    @Bean
    public CommandLineRunner initData(UserRepository userRepository, DynamoDbClient dynamoDbClient) {
        return args -> {
            try {
                // Ensure table exists (LocalStack doesn't persist tables unless configured)
                createTableIfNotExists(dynamoDbClient, "users", "userName");
                createTableIfNotExists(dynamoDbClient, "chamados", "idCham");
                createTableIfNotExists(dynamoDbClient, "pedidos_financeiros", "id");
                createTableIfNotExists(dynamoDbClient, "solicitacoes_rh", "id");
                createTableIfNotExists(dynamoDbClient, "vendas", "id");

                // Check if admin exists
                if (userRepository.findByUserName("admin") == null) {
                    User admin = new User();
                    admin.setUserName("admin");
                    admin.setPassword("admin123");
                    admin.setRealName("Administrador Sistema");
                    admin.setIdPerm(0); // Admin privilege
                    admin.setIdUnidade(1);
                    admin.setAtivo(true);
                    
                    userRepository.save(admin);
                    System.out.println(">>> Usuário ADMIN criado com sucesso: admin / admin123");
                }
                
                // Optional: Create a standard user for testing permissions
                if (userRepository.findByUserName("user") == null) {
                    User user = new User();
                    user.setUserName("user");
                    user.setPassword("user123");
                    user.setRealName("Colaborador Teste");
                    user.setIdPerm(1); // Standard user
                    user.setIdUnidade(1);
                    user.setAtivo(true);
                    
                    userRepository.save(user);
                    System.out.println(">>> Usuário TESTE criado com sucesso: user / user123");
                }

            } catch (Exception e) {
                System.err.println("Erro ao inicializar dados no DynamoDB: " + e.getMessage());
            }
        };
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
