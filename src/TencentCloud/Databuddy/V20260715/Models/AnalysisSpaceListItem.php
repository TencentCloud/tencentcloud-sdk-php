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
 * 分析空间列表项（精简视图；详情请调 GetAnalysisSpace）
 *
 * @method string getAnalysisSpaceId() 获取<p>分析空间唯一标识。由 CreateAnalysisSpace 创建成功后返回；也可从 ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) 设置<p>分析空间唯一标识。由 CreateAnalysisSpace 创建成功后返回；也可从 ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
 * @method string getName() 获取<p>分析空间名称</p>
 * @method void setName(string $Name) 设置<p>分析空间名称</p>
 * @method string getDescription() 获取<p>分析空间描述</p>
 * @method void setDescription(string $Description) 设置<p>分析空间描述</p>
 * @method string getCreateUserUin() 获取<p>创建人 UIN</p>
 * @method void setCreateUserUin(string $CreateUserUin) 设置<p>创建人 UIN</p>
 * @method string getCreateTime() 获取<p>创建时间，毫秒级 Unix 时间戳</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间，毫秒级 Unix 时间戳</p>
 * @method integer getSpaceType() 获取<p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
 * @method void setSpaceType(integer $SpaceType) 设置<p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
 * @method string getComputeResourceId() 获取<p>分析空间绑定计算资源id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setComputeResourceId(string $ComputeResourceId) 设置<p>分析空间绑定计算资源id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getClusterType() 获取<p>分析空间绑定计算资源类型标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setClusterType(string $ClusterType) 设置<p>分析空间绑定计算资源类型标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOwnerName() 获取<p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOwnerName(string $OwnerName) 设置<p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAvatar() 获取<p>用户头像</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAvatar(string $Avatar) 设置<p>用户头像</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdateUserUin() 获取<p>最新更新人uin</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdateUserUin(string $UpdateUserUin) 设置<p>最新更新人uin</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getModifyTime() 获取<p>最新更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModifyTime(string $ModifyTime) 设置<p>最新更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method AnalysisAgentHealth getHealth() 获取<p>健康度汇总（2026-11），用于列表页健康状态标签。</p>
 * @method void setHealth(AnalysisAgentHealth $Health) 设置<p>健康度汇总（2026-11），用于列表页健康状态标签。</p>
 * @method string getPrepareStatus() 获取<p>数据资产准备状态：READY / PREPARING / FAILED；PREPARING 时前端应禁用对话等入口</p>
 * @method void setPrepareStatus(string $PrepareStatus) 设置<p>数据资产准备状态：READY / PREPARING / FAILED；PREPARING 时前端应禁用对话等入口</p>
 * @method string getPrepareError() 获取<p>最近一次准备失败的原因，仅 FAILED 时有值</p>
 * @method void setPrepareError(string $PrepareError) 设置<p>最近一次准备失败的原因，仅 FAILED 时有值</p>
 * @method string getKbId() 获取<p>分析智能体绑定知识库id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setKbId(string $KbId) 设置<p>分析智能体绑定知识库id</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class AnalysisSpaceListItem extends AbstractModel
{
    /**
     * @var string <p>分析空间唯一标识。由 CreateAnalysisSpace 创建成功后返回；也可从 ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>分析空间名称</p>
     */
    public $Name;

    /**
     * @var string <p>分析空间描述</p>
     */
    public $Description;

    /**
     * @var string <p>创建人 UIN</p>
     */
    public $CreateUserUin;

    /**
     * @var string <p>创建时间，毫秒级 Unix 时间戳</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
     */
    public $SpaceType;

    /**
     * @var string <p>分析空间绑定计算资源id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ComputeResourceId;

    /**
     * @var string <p>分析空间绑定计算资源类型标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ClusterType;

    /**
     * @var string <p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OwnerName;

    /**
     * @var string <p>用户头像</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Avatar;

    /**
     * @var string <p>最新更新人uin</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdateUserUin;

    /**
     * @var string <p>最新更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModifyTime;

    /**
     * @var AnalysisAgentHealth <p>健康度汇总（2026-11），用于列表页健康状态标签。</p>
     */
    public $Health;

    /**
     * @var string <p>数据资产准备状态：READY / PREPARING / FAILED；PREPARING 时前端应禁用对话等入口</p>
     */
    public $PrepareStatus;

    /**
     * @var string <p>最近一次准备失败的原因，仅 FAILED 时有值</p>
     */
    public $PrepareError;

    /**
     * @var string <p>分析智能体绑定知识库id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $KbId;

    /**
     * @param string $AnalysisSpaceId <p>分析空间唯一标识。由 CreateAnalysisSpace 创建成功后返回；也可从 ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
     * @param string $Name <p>分析空间名称</p>
     * @param string $Description <p>分析空间描述</p>
     * @param string $CreateUserUin <p>创建人 UIN</p>
     * @param string $CreateTime <p>创建时间，毫秒级 Unix 时间戳</p>
     * @param integer $SpaceType <p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
     * @param string $ComputeResourceId <p>分析空间绑定计算资源id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ClusterType <p>分析空间绑定计算资源类型标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OwnerName <p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Avatar <p>用户头像</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdateUserUin <p>最新更新人uin</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ModifyTime <p>最新更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param AnalysisAgentHealth $Health <p>健康度汇总（2026-11），用于列表页健康状态标签。</p>
     * @param string $PrepareStatus <p>数据资产准备状态：READY / PREPARING / FAILED；PREPARING 时前端应禁用对话等入口</p>
     * @param string $PrepareError <p>最近一次准备失败的原因，仅 FAILED 时有值</p>
     * @param string $KbId <p>分析智能体绑定知识库id</p>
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
        if (array_key_exists("AnalysisSpaceId",$param) and $param["AnalysisSpaceId"] !== null) {
            $this->AnalysisSpaceId = $param["AnalysisSpaceId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("CreateUserUin",$param) and $param["CreateUserUin"] !== null) {
            $this->CreateUserUin = $param["CreateUserUin"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("SpaceType",$param) and $param["SpaceType"] !== null) {
            $this->SpaceType = $param["SpaceType"];
        }

        if (array_key_exists("ComputeResourceId",$param) and $param["ComputeResourceId"] !== null) {
            $this->ComputeResourceId = $param["ComputeResourceId"];
        }

        if (array_key_exists("ClusterType",$param) and $param["ClusterType"] !== null) {
            $this->ClusterType = $param["ClusterType"];
        }

        if (array_key_exists("OwnerName",$param) and $param["OwnerName"] !== null) {
            $this->OwnerName = $param["OwnerName"];
        }

        if (array_key_exists("Avatar",$param) and $param["Avatar"] !== null) {
            $this->Avatar = $param["Avatar"];
        }

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("Health",$param) and $param["Health"] !== null) {
            $this->Health = new AnalysisAgentHealth();
            $this->Health->deserialize($param["Health"]);
        }

        if (array_key_exists("PrepareStatus",$param) and $param["PrepareStatus"] !== null) {
            $this->PrepareStatus = $param["PrepareStatus"];
        }

        if (array_key_exists("PrepareError",$param) and $param["PrepareError"] !== null) {
            $this->PrepareError = $param["PrepareError"];
        }

        if (array_key_exists("KbId",$param) and $param["KbId"] !== null) {
            $this->KbId = $param["KbId"];
        }
    }
}
