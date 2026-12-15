<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeProcessListV2返回参数结构体
 *
 * @method MysqlProcessResult getMysqlResult() 获取<p>MySQL系列产品（mysql/cynosdb/tdstore/dcdb/mariadb）的会话列表结果。当产品为 mysql/cynosdb/tdstore/dcdb/mariadb 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMysqlResult(MysqlProcessResult $MysqlResult) 设置<p>MySQL系列产品（mysql/cynosdb/tdstore/dcdb/mariadb）的会话列表结果。当产品为 mysql/cynosdb/tdstore/dcdb/mariadb 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method MongodbProcessResult getMongodbResult() 获取<p>MongoDB产品的会话列表结果。当产品为 mongodb 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMongodbResult(MongodbProcessResult $MongodbResult) 设置<p>MongoDB产品的会话列表结果。当产品为 mongodb 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method PostgresProcessResult getPostgresResult() 获取<p>PostgreSQL产品的会话列表结果。当产品为 postgres 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPostgresResult(PostgresProcessResult $PostgresResult) 设置<p>PostgreSQL产品的会话列表结果。当产品为 postgres 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method RedisProcessResult getRedisResult() 获取<p>Redis产品的会话列表结果。当产品为 redis 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRedisResult(RedisProcessResult $RedisResult) 设置<p>Redis产品的会话列表结果。当产品为 redis 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method SqlServerProcessResult getSqlserverResult() 获取<p>SQL Server产品的会话列表结果。当产品为 sqlserver 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSqlserverResult(SqlServerProcessResult $SqlserverResult) 设置<p>SQL Server产品的会话列表结果。当产品为 sqlserver 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeProcessListV2Response extends AbstractModel
{
    /**
     * @var MysqlProcessResult <p>MySQL系列产品（mysql/cynosdb/tdstore/dcdb/mariadb）的会话列表结果。当产品为 mysql/cynosdb/tdstore/dcdb/mariadb 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MysqlResult;

    /**
     * @var MongodbProcessResult <p>MongoDB产品的会话列表结果。当产品为 mongodb 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MongodbResult;

    /**
     * @var PostgresProcessResult <p>PostgreSQL产品的会话列表结果。当产品为 postgres 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PostgresResult;

    /**
     * @var RedisProcessResult <p>Redis产品的会话列表结果。当产品为 redis 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RedisResult;

    /**
     * @var SqlServerProcessResult <p>SQL Server产品的会话列表结果。当产品为 sqlserver 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SqlserverResult;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param MysqlProcessResult $MysqlResult <p>MySQL系列产品（mysql/cynosdb/tdstore/dcdb/mariadb）的会话列表结果。当产品为 mysql/cynosdb/tdstore/dcdb/mariadb 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param MongodbProcessResult $MongodbResult <p>MongoDB产品的会话列表结果。当产品为 mongodb 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param PostgresProcessResult $PostgresResult <p>PostgreSQL产品的会话列表结果。当产品为 postgres 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param RedisProcessResult $RedisResult <p>Redis产品的会话列表结果。当产品为 redis 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param SqlServerProcessResult $SqlserverResult <p>SQL Server产品的会话列表结果。当产品为 sqlserver 时返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("MysqlResult",$param) and $param["MysqlResult"] !== null) {
            $this->MysqlResult = new MysqlProcessResult();
            $this->MysqlResult->deserialize($param["MysqlResult"]);
        }

        if (array_key_exists("MongodbResult",$param) and $param["MongodbResult"] !== null) {
            $this->MongodbResult = new MongodbProcessResult();
            $this->MongodbResult->deserialize($param["MongodbResult"]);
        }

        if (array_key_exists("PostgresResult",$param) and $param["PostgresResult"] !== null) {
            $this->PostgresResult = new PostgresProcessResult();
            $this->PostgresResult->deserialize($param["PostgresResult"]);
        }

        if (array_key_exists("RedisResult",$param) and $param["RedisResult"] !== null) {
            $this->RedisResult = new RedisProcessResult();
            $this->RedisResult->deserialize($param["RedisResult"]);
        }

        if (array_key_exists("SqlserverResult",$param) and $param["SqlserverResult"] !== null) {
            $this->SqlserverResult = new SqlServerProcessResult();
            $this->SqlserverResult->deserialize($param["SqlserverResult"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
