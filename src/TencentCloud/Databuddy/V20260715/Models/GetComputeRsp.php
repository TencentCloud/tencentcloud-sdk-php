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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 查询计算资源详情返回结果
 *
 * @method array getAccessInfos() 获取接入信息列表
 * @method void setAccessInfos(array $AccessInfos) 设置接入信息列表
 * @method ComputeBasicInfo getBasicInfo() 获取基本信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBasicInfo(ComputeBasicInfo $BasicInfo) 设置基本信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBillType() 获取计费模式。枚举值：postpaid（按量计费）、prepaid（包年包月）
 * @method void setBillType(string $BillType) 设置计费模式。枚举值：postpaid（按量计费）、prepaid（包年包月）
 * @method array getCapabilities() 获取资源能力列表：当前调用者对该计算资源拥有的操作能力，由平台 ACL 权限按最高档位收敛后返回。取值：read（查看资源）、read1（备用查看标识，历史兼容字段，始终与 read 成对返回、语义相同且无独立业务含义，调用方按 read 判断即可）、edit（编辑资源配置）、delete（删除资源）、manage（管理资源，含授权、变配与绑定）、run（启动资源）、stop（停止资源）、use（使用资源提交任务）。返回规则：MANAGE 档返回 read/read1/delete/edit/manage/run/stop/use 共 8 项；EDIT 档返回 read/read1/edit/run/stop/use；USE 档返回 read/read1/use；VIEW 档返回 read/read1；无查看权限时 GetCompute 直接返回权限错误，不返回空列表
 * @method void setCapabilities(array $Capabilities) 设置资源能力列表：当前调用者对该计算资源拥有的操作能力，由平台 ACL 权限按最高档位收敛后返回。取值：read（查看资源）、read1（备用查看标识，历史兼容字段，始终与 read 成对返回、语义相同且无独立业务含义，调用方按 read 判断即可）、edit（编辑资源配置）、delete（删除资源）、manage（管理资源，含授权、变配与绑定）、run（启动资源）、stop（停止资源）、use（使用资源提交任务）。返回规则：MANAGE 档返回 read/read1/delete/edit/manage/run/stop/use 共 8 项；EDIT 档返回 read/read1/edit/run/stop/use；USE 档返回 read/read1/use；VIEW 档返回 read/read1；无查看权限时 GetCompute 直接返回权限错误，不返回空列表
 * @method string getCreateTime() 获取创建时间，Unix 时间戳（毫秒）
 * @method void setCreateTime(string $CreateTime) 设置创建时间，Unix 时间戳（毫秒）
 * @method string getCreator() 获取创建者
 * @method void setCreator(string $Creator) 设置创建者
 * @method string getDescription() 获取描述信息
 * @method void setDescription(string $Description) 设置描述信息
 * @method string getEngineId() 获取引擎 ID
 * @method void setEngineId(string $EngineId) 设置引擎 ID
 * @method string getEngineRegion() 获取引擎地域
 * @method void setEngineRegion(string $EngineRegion) 设置引擎地域
 * @method string getExpirationTime() 获取到期时间，Unix 时间戳（毫秒）
 * @method void setExpirationTime(string $ExpirationTime) 设置到期时间，Unix 时间戳（毫秒）
 * @method PayInfoOpenAPI getPayInfo() 获取付费信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPayInfo(PayInfoOpenAPI $PayInfo) 设置付费信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method ComputeConfig getResourceConfig() 获取资源配置信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceConfig(ComputeConfig $ResourceConfig) 设置资源配置信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdateTime() 获取更新时间，Unix 时间戳（毫秒）
 * @method void setUpdateTime(string $UpdateTime) 设置更新时间，Unix 时间戳（毫秒）
 */
class GetComputeRsp extends AbstractModel
{
    /**
     * @var array 接入信息列表
     */
    public $AccessInfos;

    /**
     * @var ComputeBasicInfo 基本信息
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BasicInfo;

    /**
     * @var string 计费模式。枚举值：postpaid（按量计费）、prepaid（包年包月）
     */
    public $BillType;

    /**
     * @var array 资源能力列表：当前调用者对该计算资源拥有的操作能力，由平台 ACL 权限按最高档位收敛后返回。取值：read（查看资源）、read1（备用查看标识，历史兼容字段，始终与 read 成对返回、语义相同且无独立业务含义，调用方按 read 判断即可）、edit（编辑资源配置）、delete（删除资源）、manage（管理资源，含授权、变配与绑定）、run（启动资源）、stop（停止资源）、use（使用资源提交任务）。返回规则：MANAGE 档返回 read/read1/delete/edit/manage/run/stop/use 共 8 项；EDIT 档返回 read/read1/edit/run/stop/use；USE 档返回 read/read1/use；VIEW 档返回 read/read1；无查看权限时 GetCompute 直接返回权限错误，不返回空列表
     */
    public $Capabilities;

    /**
     * @var string 创建时间，Unix 时间戳（毫秒）
     */
    public $CreateTime;

    /**
     * @var string 创建者
     */
    public $Creator;

    /**
     * @var string 描述信息
     */
    public $Description;

    /**
     * @var string 引擎 ID
     */
    public $EngineId;

    /**
     * @var string 引擎地域
     */
    public $EngineRegion;

    /**
     * @var string 到期时间，Unix 时间戳（毫秒）
     */
    public $ExpirationTime;

    /**
     * @var PayInfoOpenAPI 付费信息
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PayInfo;

    /**
     * @var ComputeConfig 资源配置信息
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceConfig;

    /**
     * @var string 更新时间，Unix 时间戳（毫秒）
     */
    public $UpdateTime;

    /**
     * @param array $AccessInfos 接入信息列表
     * @param ComputeBasicInfo $BasicInfo 基本信息
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BillType 计费模式。枚举值：postpaid（按量计费）、prepaid（包年包月）
     * @param array $Capabilities 资源能力列表：当前调用者对该计算资源拥有的操作能力，由平台 ACL 权限按最高档位收敛后返回。取值：read（查看资源）、read1（备用查看标识，历史兼容字段，始终与 read 成对返回、语义相同且无独立业务含义，调用方按 read 判断即可）、edit（编辑资源配置）、delete（删除资源）、manage（管理资源，含授权、变配与绑定）、run（启动资源）、stop（停止资源）、use（使用资源提交任务）。返回规则：MANAGE 档返回 read/read1/delete/edit/manage/run/stop/use 共 8 项；EDIT 档返回 read/read1/edit/run/stop/use；USE 档返回 read/read1/use；VIEW 档返回 read/read1；无查看权限时 GetCompute 直接返回权限错误，不返回空列表
     * @param string $CreateTime 创建时间，Unix 时间戳（毫秒）
     * @param string $Creator 创建者
     * @param string $Description 描述信息
     * @param string $EngineId 引擎 ID
     * @param string $EngineRegion 引擎地域
     * @param string $ExpirationTime 到期时间，Unix 时间戳（毫秒）
     * @param PayInfoOpenAPI $PayInfo 付费信息
注意：此字段可能返回 null，表示取不到有效值。
     * @param ComputeConfig $ResourceConfig 资源配置信息
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdateTime 更新时间，Unix 时间戳（毫秒）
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
        if (array_key_exists("AccessInfos",$param) and $param["AccessInfos"] !== null) {
            $this->AccessInfos = [];
            foreach ($param["AccessInfos"] as $key => $value){
                $obj = new ComputeAccessInfo();
                $obj->deserialize($value);
                array_push($this->AccessInfos, $obj);
            }
        }

        if (array_key_exists("BasicInfo",$param) and $param["BasicInfo"] !== null) {
            $this->BasicInfo = new ComputeBasicInfo();
            $this->BasicInfo->deserialize($param["BasicInfo"]);
        }

        if (array_key_exists("BillType",$param) and $param["BillType"] !== null) {
            $this->BillType = $param["BillType"];
        }

        if (array_key_exists("Capabilities",$param) and $param["Capabilities"] !== null) {
            $this->Capabilities = $param["Capabilities"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = $param["Creator"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("EngineId",$param) and $param["EngineId"] !== null) {
            $this->EngineId = $param["EngineId"];
        }

        if (array_key_exists("EngineRegion",$param) and $param["EngineRegion"] !== null) {
            $this->EngineRegion = $param["EngineRegion"];
        }

        if (array_key_exists("ExpirationTime",$param) and $param["ExpirationTime"] !== null) {
            $this->ExpirationTime = $param["ExpirationTime"];
        }

        if (array_key_exists("PayInfo",$param) and $param["PayInfo"] !== null) {
            $this->PayInfo = new PayInfoOpenAPI();
            $this->PayInfo->deserialize($param["PayInfo"]);
        }

        if (array_key_exists("ResourceConfig",$param) and $param["ResourceConfig"] !== null) {
            $this->ResourceConfig = new ComputeConfig();
            $this->ResourceConfig->deserialize($param["ResourceConfig"]);
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
