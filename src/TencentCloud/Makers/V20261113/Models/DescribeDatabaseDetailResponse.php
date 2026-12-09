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
 * DescribeDatabaseDetail返回参数结构体
 *
 * @method string getDatabaseId() 获取<p>平台托管 PostgreSQL 的库 ID。</p><p>平台托管 PostgreSQL 的库 ID，makers- 加 8 位小写字母或数字</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatabaseId(string $DatabaseId) 设置<p>平台托管 PostgreSQL 的库 ID。</p><p>平台托管 PostgreSQL 的库 ID，makers- 加 8 位小写字母或数字</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取<p>数据库名称。</p><p>数据库名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置<p>数据库名称。</p><p>数据库名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDisplayName() 获取<p>数据库展示名称。</p><p>展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDisplayName(string $DisplayName) 设置<p>数据库展示名称。</p><p>展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPlan() 获取<p>生效套餐，配额按此套餐计算。</p><p>按站点推导的套餐。plan-free、plan-makers-pro、plan-makers-business。库数上限按这个套餐算</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPlan(string $Plan) 设置<p>生效套餐，配额按此套餐计算。</p><p>按站点推导的套餐。plan-free、plan-makers-pro、plan-makers-business。库数上限按这个套餐算</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRegion() 获取<p>数据库所在地域，不是公共请求接入地域。</p><p>库所在地域。ap-guangzhou、ap-singapore。这是库地域，不是公共参数 Region</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRegion(string $Region) 设置<p>数据库所在地域，不是公共请求接入地域。</p><p>库所在地域。ap-guangzhou、ap-singapore。这是库地域，不是公共参数 Region</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getZoneId() 获取<p>数据库归属工作空间。</p><p>库归属站点</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setZoneId(string $ZoneId) 设置<p>数据库归属工作空间。</p><p>库归属站点</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取<p>库状态：CREATING、READY、MIGRATING、DELETING、DELETED 或 FAILED。</p><p>库状态。CREATING、READY、MIGRATING、DELETING、DELETED、FAILED</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置<p>库状态：CREATING、READY、MIGRATING、DELETING、DELETED 或 FAILED。</p><p>库状态。CREATING、READY、MIGRATING、DELETING、DELETED、FAILED</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFailureCode() 获取<p>建库失败码，例如 ProvisionFailed；成功时为 null。</p><p>失败码。成功时为空</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFailureCode(string $FailureCode) 设置<p>建库失败码，例如 ProvisionFailed；成功时为 null。</p><p>失败码。成功时为空</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getStorageOverLimit() 获取<p>是否因存储超限被设为只读；读取失败时为 false。</p><p>存储达到配额、库已被设为只读时为 true。查询失败按 false</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStorageOverLimit(boolean $StorageOverLimit) 设置<p>是否因存储超限被设为只读；读取失败时为 false。</p><p>存储达到配额、库已被设为只读时为 true。查询失败按 false</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataApiHost() 获取<p>Data API 主机名；不可用时不返回。</p><p>Data API 主机名。未知地域时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataApiHost(string $DataApiHost) 设置<p>Data API 主机名；不可用时不返回。</p><p>Data API 主机名。未知地域时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataApiUrl() 获取<p>Data API 地址；不可用时不返回。</p><p>Data API 地址，https://{DataApiHost}/rest/v1。未知地域时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataApiUrl(string $DataApiUrl) 设置<p>Data API 地址；不可用时不返回。</p><p>Data API 地址，https://{DataApiHost}/rest/v1。未知地域时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPublishableKey() 获取<p>Data API 可公开密钥，以 pk_ 开头；没有时不返回。</p><p>Data API 可公开密钥，pk_ 开头。台账里没有时不返回。sk_ 只在 RevealDatabaseCredential 下发</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublishableKey(string $PublishableKey) 设置<p>Data API 可公开密钥，以 pk_ 开头；没有时不返回。</p><p>Data API 可公开密钥，pk_ 开头。台账里没有时不返回。sk_ 只在 RevealDatabaseCredential 下发</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreatedOn() 获取<p>创建时间。</p><p>创建时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreatedOn(string $CreatedOn) 设置<p>创建时间。</p><p>创建时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getModifiedOn() 获取<p>最后修改时间。</p><p>最后修改时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModifiedOn(string $ModifiedOn) 设置<p>最后修改时间。</p><p>最后修改时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getStorageUsedBytes() 获取<p>数据库实际磁盘用量（字节）；仅 READY 且读到用量时返回，缺省不等于 0。</p>
 * @method void setStorageUsedBytes(integer $StorageUsedBytes) 设置<p>数据库实际磁盘用量（字节）；仅 READY 且读到用量时返回，缺省不等于 0。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeDatabaseDetailResponse extends AbstractModel
{
    /**
     * @var string <p>平台托管 PostgreSQL 的库 ID。</p><p>平台托管 PostgreSQL 的库 ID，makers- 加 8 位小写字母或数字</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatabaseId;

    /**
     * @var string <p>数据库名称。</p><p>数据库名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var string <p>数据库展示名称。</p><p>展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DisplayName;

    /**
     * @var string <p>生效套餐，配额按此套餐计算。</p><p>按站点推导的套餐。plan-free、plan-makers-pro、plan-makers-business。库数上限按这个套餐算</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Plan;

    /**
     * @var string <p>数据库所在地域，不是公共请求接入地域。</p><p>库所在地域。ap-guangzhou、ap-singapore。这是库地域，不是公共参数 Region</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Region;

    /**
     * @var string <p>数据库归属工作空间。</p><p>库归属站点</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ZoneId;

    /**
     * @var string <p>库状态：CREATING、READY、MIGRATING、DELETING、DELETED 或 FAILED。</p><p>库状态。CREATING、READY、MIGRATING、DELETING、DELETED、FAILED</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @var string <p>建库失败码，例如 ProvisionFailed；成功时为 null。</p><p>失败码。成功时为空</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FailureCode;

    /**
     * @var boolean <p>是否因存储超限被设为只读；读取失败时为 false。</p><p>存储达到配额、库已被设为只读时为 true。查询失败按 false</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StorageOverLimit;

    /**
     * @var string <p>Data API 主机名；不可用时不返回。</p><p>Data API 主机名。未知地域时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataApiHost;

    /**
     * @var string <p>Data API 地址；不可用时不返回。</p><p>Data API 地址，https://{DataApiHost}/rest/v1。未知地域时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataApiUrl;

    /**
     * @var string <p>Data API 可公开密钥，以 pk_ 开头；没有时不返回。</p><p>Data API 可公开密钥，pk_ 开头。台账里没有时不返回。sk_ 只在 RevealDatabaseCredential 下发</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublishableKey;

    /**
     * @var string <p>创建时间。</p><p>创建时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreatedOn;

    /**
     * @var string <p>最后修改时间。</p><p>最后修改时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModifiedOn;

    /**
     * @var integer <p>数据库实际磁盘用量（字节）；仅 READY 且读到用量时返回，缺省不等于 0。</p>
     */
    public $StorageUsedBytes;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $DatabaseId <p>平台托管 PostgreSQL 的库 ID。</p><p>平台托管 PostgreSQL 的库 ID，makers- 加 8 位小写字母或数字</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name <p>数据库名称。</p><p>数据库名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DisplayName <p>数据库展示名称。</p><p>展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Plan <p>生效套餐，配额按此套餐计算。</p><p>按站点推导的套餐。plan-free、plan-makers-pro、plan-makers-business。库数上限按这个套餐算</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Region <p>数据库所在地域，不是公共请求接入地域。</p><p>库所在地域。ap-guangzhou、ap-singapore。这是库地域，不是公共参数 Region</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ZoneId <p>数据库归属工作空间。</p><p>库归属站点</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status <p>库状态：CREATING、READY、MIGRATING、DELETING、DELETED 或 FAILED。</p><p>库状态。CREATING、READY、MIGRATING、DELETING、DELETED、FAILED</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FailureCode <p>建库失败码，例如 ProvisionFailed；成功时为 null。</p><p>失败码。成功时为空</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $StorageOverLimit <p>是否因存储超限被设为只读；读取失败时为 false。</p><p>存储达到配额、库已被设为只读时为 true。查询失败按 false</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataApiHost <p>Data API 主机名；不可用时不返回。</p><p>Data API 主机名。未知地域时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataApiUrl <p>Data API 地址；不可用时不返回。</p><p>Data API 地址，https://{DataApiHost}/rest/v1。未知地域时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PublishableKey <p>Data API 可公开密钥，以 pk_ 开头；没有时不返回。</p><p>Data API 可公开密钥，pk_ 开头。台账里没有时不返回。sk_ 只在 RevealDatabaseCredential 下发</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreatedOn <p>创建时间。</p><p>创建时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ModifiedOn <p>最后修改时间。</p><p>最后修改时间，ISO 8601</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $StorageUsedBytes <p>数据库实际磁盘用量（字节）；仅 READY 且读到用量时返回，缺省不等于 0。</p>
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
        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("Plan",$param) and $param["Plan"] !== null) {
            $this->Plan = $param["Plan"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("FailureCode",$param) and $param["FailureCode"] !== null) {
            $this->FailureCode = $param["FailureCode"];
        }

        if (array_key_exists("StorageOverLimit",$param) and $param["StorageOverLimit"] !== null) {
            $this->StorageOverLimit = $param["StorageOverLimit"];
        }

        if (array_key_exists("DataApiHost",$param) and $param["DataApiHost"] !== null) {
            $this->DataApiHost = $param["DataApiHost"];
        }

        if (array_key_exists("DataApiUrl",$param) and $param["DataApiUrl"] !== null) {
            $this->DataApiUrl = $param["DataApiUrl"];
        }

        if (array_key_exists("PublishableKey",$param) and $param["PublishableKey"] !== null) {
            $this->PublishableKey = $param["PublishableKey"];
        }

        if (array_key_exists("CreatedOn",$param) and $param["CreatedOn"] !== null) {
            $this->CreatedOn = $param["CreatedOn"];
        }

        if (array_key_exists("ModifiedOn",$param) and $param["ModifiedOn"] !== null) {
            $this->ModifiedOn = $param["ModifiedOn"];
        }

        if (array_key_exists("StorageUsedBytes",$param) and $param["StorageUsedBytes"] !== null) {
            $this->StorageUsedBytes = $param["StorageUsedBytes"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
