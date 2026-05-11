import java.util.Random;
import java.io.FileWriter;
import java.io.IOException;

public class GenerateId {

    public static String UNIQUE_ID;
    private static final String CHAR_POOL = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";

    public static String generateUniqueId() {
        StringBuilder id = new StringBuilder("SNPSU");
        Random random = new Random();

        for (int i = 0; i < 7; i++) {
            int index = random.nextInt(CHAR_POOL.length());
            id.append(CHAR_POOL.charAt(index));
        }

        UNIQUE_ID = id.toString();
        return UNIQUE_ID;
    }

    public static void main(String[] args) {

        String generatedId = generateUniqueId();
        System.out.println("Generated ID: " + generatedId);

        try {
            // ❗ overwrite mode (old ID replaced)
            FileWriter writer = new FileWriter("generatedid.txt");
            writer.write(generatedId);
            writer.close();

            System.out.println("Old ID replaced with new ID in generatedid.txt");
        } 
        catch (IOException e) {
            System.out.println("Error while writing to file");
            e.printStackTrace();
        }
    }
}
