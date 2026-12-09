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
namespace TencentCloud\Tse\V20201207\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 网络访问策略
 *
 * @method string getMode() 获取访问模式：Whitelist|Blacklist
 * @method void setMode(string $Mode) 设置访问模式：Whitelist|Blacklist
 * @method array getCidrWhiteList() 获取白名单列表
 * @method void setCidrWhiteList(array $CidrWhiteList) 设置白名单列表
 * @method array getCidrBlackList() 获取黑名单列表
 * @method void setCidrBlackList(array $CidrBlackList) 设置黑名单列表
 * @method string getAccessControlSource() 获取访问策略来源：GlobalConfig / Custom。Describe 回填；Modify 入参不传默认 Custom。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAccessControlSource(string $AccessControlSource) 设置访问策略来源：GlobalConfig / Custom。Describe 回填；Modify 入参不传默认 Custom。
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getGlobalConfigId() 获取全局配置ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGlobalConfigId(string $GlobalConfigId) 设置全局配置ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getConfigName() 获取引用配置名（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConfigName(string $ConfigName) 设置引用配置名（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getConfigType() 获取引用配置的 Type（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConfigType(string $ConfigType) 设置引用配置的 Type（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSyncStatus() 获取同步状态：pushing / synced / failed（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSyncStatus(string $SyncStatus) 设置同步状态：pushing / synced / failed（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSyncMessage() 获取同步失败原因（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSyncMessage(string $SyncMessage) 设置同步失败原因（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
 */
class NetworkAccessControl extends AbstractModel
{
    /**
     * @var string 访问模式：Whitelist|Blacklist
     */
    public $Mode;

    /**
     * @var array 白名单列表
     */
    public $CidrWhiteList;

    /**
     * @var array 黑名单列表
     */
    public $CidrBlackList;

    /**
     * @var string 访问策略来源：GlobalConfig / Custom。Describe 回填；Modify 入参不传默认 Custom。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AccessControlSource;

    /**
     * @var string 全局配置ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GlobalConfigId;

    /**
     * @var string 引用配置名（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConfigName;

    /**
     * @var string 引用配置的 Type（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConfigType;

    /**
     * @var string 同步状态：pushing / synced / failed（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SyncStatus;

    /**
     * @var string 同步失败原因（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SyncMessage;

    /**
     * @param string $Mode 访问模式：Whitelist|Blacklist
     * @param array $CidrWhiteList 白名单列表
     * @param array $CidrBlackList 黑名单列表
     * @param string $AccessControlSource 访问策略来源：GlobalConfig / Custom。Describe 回填；Modify 入参不传默认 Custom。
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $GlobalConfigId 全局配置ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ConfigName 引用配置名（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ConfigType 引用配置的 Type（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SyncStatus 同步状态：pushing / synced / failed（Describe 回填）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SyncMessage 同步失败原因（Describe 回填）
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
        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("CidrWhiteList",$param) and $param["CidrWhiteList"] !== null) {
            $this->CidrWhiteList = $param["CidrWhiteList"];
        }

        if (array_key_exists("CidrBlackList",$param) and $param["CidrBlackList"] !== null) {
            $this->CidrBlackList = $param["CidrBlackList"];
        }

        if (array_key_exists("AccessControlSource",$param) and $param["AccessControlSource"] !== null) {
            $this->AccessControlSource = $param["AccessControlSource"];
        }

        if (array_key_exists("GlobalConfigId",$param) and $param["GlobalConfigId"] !== null) {
            $this->GlobalConfigId = $param["GlobalConfigId"];
        }

        if (array_key_exists("ConfigName",$param) and $param["ConfigName"] !== null) {
            $this->ConfigName = $param["ConfigName"];
        }

        if (array_key_exists("ConfigType",$param) and $param["ConfigType"] !== null) {
            $this->ConfigType = $param["ConfigType"];
        }

        if (array_key_exists("SyncStatus",$param) and $param["SyncStatus"] !== null) {
            $this->SyncStatus = $param["SyncStatus"];
        }

        if (array_key_exists("SyncMessage",$param) and $param["SyncMessage"] !== null) {
            $this->SyncMessage = $param["SyncMessage"];
        }
    }
}
