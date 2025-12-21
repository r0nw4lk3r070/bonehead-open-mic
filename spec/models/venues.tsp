import "./common.tsp"; 

model Venue extends Timestamps {
  @visibility("read")
  @key
  id: int32;

  name: string;
  description: string;
  createdBy: int32;
}
