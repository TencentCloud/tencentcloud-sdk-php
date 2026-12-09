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
 * 项目已绑定的数据库
 *
 * @method string getBindingId() 获取<p>绑定记录 ID，pgbind- 开头</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBindingId(string $BindingId) 设置<p>绑定记录 ID，pgbind- 开头</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDatabaseId() 获取<p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatabaseId(string $DatabaseId) 设置<p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取<p>数据库名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置<p>数据库名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDisplayName() 获取<p>展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDisplayName(string $DisplayName) 设置<p>展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取<p>库状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置<p>库状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getStorageOverLimit() 获取<p>存储是否已超限被设为只读</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStorageOverLimit(boolean $StorageOverLimit) 设置<p>存储是否已超限被设为只读</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAlias() 获取<p>环境变量前缀</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAlias(string $Alias) 设置<p>环境变量前缀</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataApiUrl() 获取<p>Data API 地址。没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataApiUrl(string $DataApiUrl) 设置<p>Data API 地址。没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class ProjectDatabase extends AbstractModel
{
    /**
     * @var string <p>绑定记录 ID，pgbind- 开头</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BindingId;

    /**
     * @var string <p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatabaseId;

    /**
     * @var string <p>数据库名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var string <p>展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DisplayName;

    /**
     * @var string <p>库状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @var boolean <p>存储是否已超限被设为只读</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StorageOverLimit;

    /**
     * @var string <p>环境变量前缀</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Alias;

    /**
     * @var string <p>Data API 地址。没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataApiUrl;

    /**
     * @param string $BindingId <p>绑定记录 ID，pgbind- 开头</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DatabaseId <p>库 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name <p>数据库名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DisplayName <p>展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status <p>库状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $StorageOverLimit <p>存储是否已超限被设为只读</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Alias <p>环境变量前缀</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataApiUrl <p>Data API 地址。没有时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StorageOverLimit",$param) and $param["StorageOverLimit"] !== null) {
            $this->StorageOverLimit = $param["StorageOverLimit"];
        }

        if (array_key_exists("Alias",$param) and $param["Alias"] !== null) {
            $this->Alias = $param["Alias"];
        }

        if (array_key_exists("DataApiUrl",$param) and $param["DataApiUrl"] !== null) {
            $this->DataApiUrl = $param["DataApiUrl"];
        }
    }
}
