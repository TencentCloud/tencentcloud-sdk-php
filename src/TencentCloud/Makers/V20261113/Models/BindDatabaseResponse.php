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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * BindDatabase返回参数结构体
 *
 * @method string getBindingId() 获取<p>绑定记录 ID，以 pgbind- 开头。</p><p>绑定记录 ID，pgbind- 开头</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBindingId(string $BindingId) 设置<p>绑定记录 ID，以 pgbind- 开头。</p><p>绑定记录 ID，pgbind- 开头</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDatabaseId() 获取<p>平台托管 PostgreSQL 的库 ID。</p><p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatabaseId(string $DatabaseId) 设置<p>平台托管 PostgreSQL 的库 ID。</p><p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProjectId() 获取<p>项目 ID。</p><p>项目 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjectId(string $ProjectId) 设置<p>项目 ID。</p><p>项目 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAlias() 获取<p>绑定的环境变量前缀。</p><p>别名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAlias(string $Alias) 设置<p>绑定的环境变量前缀。</p><p>别名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreatedOn() 获取<p>创建时间。</p><p>创建时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreatedOn(string $CreatedOn) 设置<p>创建时间。</p><p>创建时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class BindDatabaseResponse extends AbstractModel
{
    /**
     * @var string <p>绑定记录 ID，以 pgbind- 开头。</p><p>绑定记录 ID，pgbind- 开头</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BindingId;

    /**
     * @var string <p>平台托管 PostgreSQL 的库 ID。</p><p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatabaseId;

    /**
     * @var string <p>项目 ID。</p><p>项目 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProjectId;

    /**
     * @var string <p>绑定的环境变量前缀。</p><p>别名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Alias;

    /**
     * @var string <p>创建时间。</p><p>创建时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreatedOn;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $BindingId <p>绑定记录 ID，以 pgbind- 开头。</p><p>绑定记录 ID，pgbind- 开头</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DatabaseId <p>平台托管 PostgreSQL 的库 ID。</p><p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProjectId <p>项目 ID。</p><p>项目 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Alias <p>绑定的环境变量前缀。</p><p>别名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreatedOn <p>创建时间。</p><p>创建时间，ISO 8601</p>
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
        if (array_key_exists("BindingId",$param) and $param["BindingId"] !== null) {
            $this->BindingId = $param["BindingId"];
        }

        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Alias",$param) and $param["Alias"] !== null) {
            $this->Alias = $param["Alias"];
        }

        if (array_key_exists("CreatedOn",$param) and $param["CreatedOn"] !== null) {
            $this->CreatedOn = $param["CreatedOn"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
