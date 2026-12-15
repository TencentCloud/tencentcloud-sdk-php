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
 * 获取分析空间详情响应（仅基础信息，不含资源列表）。资源列表请调 ListAnalysisSpaceResources。
 *
 * @method string getAnalysisSpaceId() 获取<p>分析空间唯一标识。由 CreateAnalysisSpace 创建成功后返回；也可从 ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) 设置<p>分析空间唯一标识。由 CreateAnalysisSpace 创建成功后返回；也可从 ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
 * @method string getName() 获取<p>分析空间名称</p>
 * @method void setName(string $Name) 设置<p>分析空间名称</p>
 * @method string getDescription() 获取<p>分析空间描述（可能为空串）</p>
 * @method void setDescription(string $Description) 设置<p>分析空间描述（可能为空串）</p>
 * @method string getCreateUserUin() 获取<p>创建人 UIN</p>
 * @method void setCreateUserUin(string $CreateUserUin) 设置<p>创建人 UIN</p>
 * @method string getCreateTime() 获取<p>创建时间，毫秒级 Unix 时间戳（如 1784616382163）</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间，毫秒级 Unix 时间戳（如 1784616382163）</p>
 * @method string getUpdateUserUin() 获取<p>最近修改人 UIN</p>
 * @method void setUpdateUserUin(string $UpdateUserUin) 设置<p>最近修改人 UIN</p>
 * @method string getModifyTime() 获取<p>最近修改时间，毫秒级 Unix 时间戳（如 1784616382163）</p>
 * @method void setModifyTime(string $ModifyTime) 设置<p>最近修改时间，毫秒级 Unix 时间戳（如 1784616382163）</p>
 * @method array getExampleQuestions() 获取<p>示例问题列表（无示例问题时为空数组 []）</p>
 * @method void setExampleQuestions(array $ExampleQuestions) 设置<p>示例问题列表（无示例问题时为空数组 []）</p>
 * @method AnalysisSpacePermissionInfo getPermissionInfo() 获取<p>当前用户对该分析空间的权限信息（仅供 UI 展示，非鉴权依据）。权限服务异常时为 null，前端应按最小权限兜底</p>
 * @method void setPermissionInfo(AnalysisSpacePermissionInfo $PermissionInfo) 设置<p>当前用户对该分析空间的权限信息（仅供 UI 展示，非鉴权依据）。权限服务异常时为 null，前端应按最小权限兜底</p>
 * @method string getKbId() 获取<p>绑定的私有知识库 ID（只要分析空间存在，此字段一定非空）</p>
 * @method void setKbId(string $KbId) 设置<p>绑定的私有知识库 ID（只要分析空间存在，此字段一定非空）</p>
 * @method integer getSpaceType() 获取<p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
 * @method void setSpaceType(integer $SpaceType) 设置<p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
 * @method string getComputeResourceId() 获取<p>计算资源id</p>
 * @method void setComputeResourceId(string $ComputeResourceId) 设置<p>计算资源id</p>
 * @method string getClusterType() 获取<p>计算资源id类型（SPARK/DORIS）</p>
 * @method void setClusterType(string $ClusterType) 设置<p>计算资源id类型（SPARK/DORIS）</p>
 * @method string getHomepageImage() 获取<p>嵌出页首页图片 URL（华莱士嵌出界面优化需求）；空串表示未设置。DB 直读，展示在嵌出页首页中部品牌图区。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHomepageImage(string $HomepageImage) 设置<p>嵌出页首页图片 URL（华莱士嵌出界面优化需求）；空串表示未设置。DB 直读，展示在嵌出页首页中部品牌图区。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getWelcomeMessage() 获取<p>嵌出页首页欢迎语（华莱士嵌出界面优化需求）；空串表示未设置（首页不展示）。DB 直读，展示在嵌出页首页顶部标题下方；建议 ≤ 30 字。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setWelcomeMessage(string $WelcomeMessage) 设置<p>嵌出页首页欢迎语（华莱士嵌出界面优化需求）；空串表示未设置（首页不展示）。DB 直读，展示在嵌出页首页顶部标题下方；建议 ≤ 30 字。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getShowSql() 获取<p>sql是否展示（1-展示，0-不展示），默认1</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setShowSql(integer $ShowSql) 设置<p>sql是否展示（1-展示，0-不展示），默认1</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOwnerName() 获取<p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOwnerName(string $OwnerName) 设置<p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAvatar() 获取<p>用户头像</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAvatar(string $Avatar) 设置<p>用户头像</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method AnalysisAgentHealth getHealth() 获取健康度汇总（2026-11）；HealthStatus=UNCHECKED 表示从未成功检查过或结果已过期。
 * @method void setHealth(AnalysisAgentHealth $Health) 设置健康度汇总（2026-11）；HealthStatus=UNCHECKED 表示从未成功检查过或结果已过期。
 * @method string getPrepareStatus() 获取<p>数据资产准备状态：READY（就绪）/ PREPARING（准备中，不能对话、不能再次编辑资源）/ FAILED（准备失败，资源已回滚到提交前）</p>
 * @method void setPrepareStatus(string $PrepareStatus) 设置<p>数据资产准备状态：READY（就绪）/ PREPARING（准备中，不能对话、不能再次编辑资源）/ FAILED（准备失败，资源已回滚到提交前）</p>
 * @method string getPrepareError() 获取<p>最近一次准备失败的原因，仅 FAILED 时有值</p>
 * @method void setPrepareError(string $PrepareError) 设置<p>最近一次准备失败的原因，仅 FAILED 时有值</p>
 * @method string getReportStyle() 获取<p>分析报告偏好：TRACEABLE=分析溯源，PRESENTATION=汇报与分享。</p>
 * @method void setReportStyle(string $ReportStyle) 设置<p>分析报告偏好：TRACEABLE=分析溯源，PRESENTATION=汇报与分享。</p>
 */
class GetAnalysisSpaceRsp extends AbstractModel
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
     * @var string <p>分析空间描述（可能为空串）</p>
     */
    public $Description;

    /**
     * @var string <p>创建人 UIN</p>
     */
    public $CreateUserUin;

    /**
     * @var string <p>创建时间，毫秒级 Unix 时间戳（如 1784616382163）</p>
     */
    public $CreateTime;

    /**
     * @var string <p>最近修改人 UIN</p>
     */
    public $UpdateUserUin;

    /**
     * @var string <p>最近修改时间，毫秒级 Unix 时间戳（如 1784616382163）</p>
     */
    public $ModifyTime;

    /**
     * @var array <p>示例问题列表（无示例问题时为空数组 []）</p>
     */
    public $ExampleQuestions;

    /**
     * @var AnalysisSpacePermissionInfo <p>当前用户对该分析空间的权限信息（仅供 UI 展示，非鉴权依据）。权限服务异常时为 null，前端应按最小权限兜底</p>
     */
    public $PermissionInfo;

    /**
     * @var string <p>绑定的私有知识库 ID（只要分析空间存在，此字段一定非空）</p>
     */
    public $KbId;

    /**
     * @var integer <p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
     */
    public $SpaceType;

    /**
     * @var string <p>计算资源id</p>
     */
    public $ComputeResourceId;

    /**
     * @var string <p>计算资源id类型（SPARK/DORIS）</p>
     */
    public $ClusterType;

    /**
     * @var string <p>嵌出页首页图片 URL（华莱士嵌出界面优化需求）；空串表示未设置。DB 直读，展示在嵌出页首页中部品牌图区。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HomepageImage;

    /**
     * @var string <p>嵌出页首页欢迎语（华莱士嵌出界面优化需求）；空串表示未设置（首页不展示）。DB 直读，展示在嵌出页首页顶部标题下方；建议 ≤ 30 字。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $WelcomeMessage;

    /**
     * @var integer <p>sql是否展示（1-展示，0-不展示），默认1</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ShowSql;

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
     * @var AnalysisAgentHealth 健康度汇总（2026-11）；HealthStatus=UNCHECKED 表示从未成功检查过或结果已过期。
     */
    public $Health;

    /**
     * @var string <p>数据资产准备状态：READY（就绪）/ PREPARING（准备中，不能对话、不能再次编辑资源）/ FAILED（准备失败，资源已回滚到提交前）</p>
     */
    public $PrepareStatus;

    /**
     * @var string <p>最近一次准备失败的原因，仅 FAILED 时有值</p>
     */
    public $PrepareError;

    /**
     * @var string <p>分析报告偏好：TRACEABLE=分析溯源，PRESENTATION=汇报与分享。</p>
     */
    public $ReportStyle;

    /**
     * @param string $AnalysisSpaceId <p>分析空间唯一标识。由 CreateAnalysisSpace 创建成功后返回；也可从 ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
     * @param string $Name <p>分析空间名称</p>
     * @param string $Description <p>分析空间描述（可能为空串）</p>
     * @param string $CreateUserUin <p>创建人 UIN</p>
     * @param string $CreateTime <p>创建时间，毫秒级 Unix 时间戳（如 1784616382163）</p>
     * @param string $UpdateUserUin <p>最近修改人 UIN</p>
     * @param string $ModifyTime <p>最近修改时间，毫秒级 Unix 时间戳（如 1784616382163）</p>
     * @param array $ExampleQuestions <p>示例问题列表（无示例问题时为空数组 []）</p>
     * @param AnalysisSpacePermissionInfo $PermissionInfo <p>当前用户对该分析空间的权限信息（仅供 UI 展示，非鉴权依据）。权限服务异常时为 null，前端应按最小权限兜底</p>
     * @param string $KbId <p>绑定的私有知识库 ID（只要分析空间存在，此字段一定非空）</p>
     * @param integer $SpaceType <p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
     * @param string $ComputeResourceId <p>计算资源id</p>
     * @param string $ClusterType <p>计算资源id类型（SPARK/DORIS）</p>
     * @param string $HomepageImage <p>嵌出页首页图片 URL（华莱士嵌出界面优化需求）；空串表示未设置。DB 直读，展示在嵌出页首页中部品牌图区。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $WelcomeMessage <p>嵌出页首页欢迎语（华莱士嵌出界面优化需求）；空串表示未设置（首页不展示）。DB 直读，展示在嵌出页首页顶部标题下方；建议 ≤ 30 字。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ShowSql <p>sql是否展示（1-展示，0-不展示），默认1</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OwnerName <p>负责人名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Avatar <p>用户头像</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param AnalysisAgentHealth $Health 健康度汇总（2026-11）；HealthStatus=UNCHECKED 表示从未成功检查过或结果已过期。
     * @param string $PrepareStatus <p>数据资产准备状态：READY（就绪）/ PREPARING（准备中，不能对话、不能再次编辑资源）/ FAILED（准备失败，资源已回滚到提交前）</p>
     * @param string $PrepareError <p>最近一次准备失败的原因，仅 FAILED 时有值</p>
     * @param string $ReportStyle <p>分析报告偏好：TRACEABLE=分析溯源，PRESENTATION=汇报与分享。</p>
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

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("ExampleQuestions",$param) and $param["ExampleQuestions"] !== null) {
            $this->ExampleQuestions = $param["ExampleQuestions"];
        }

        if (array_key_exists("PermissionInfo",$param) and $param["PermissionInfo"] !== null) {
            $this->PermissionInfo = new AnalysisSpacePermissionInfo();
            $this->PermissionInfo->deserialize($param["PermissionInfo"]);
        }

        if (array_key_exists("KbId",$param) and $param["KbId"] !== null) {
            $this->KbId = $param["KbId"];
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

        if (array_key_exists("HomepageImage",$param) and $param["HomepageImage"] !== null) {
            $this->HomepageImage = $param["HomepageImage"];
        }

        if (array_key_exists("WelcomeMessage",$param) and $param["WelcomeMessage"] !== null) {
            $this->WelcomeMessage = $param["WelcomeMessage"];
        }

        if (array_key_exists("ShowSql",$param) and $param["ShowSql"] !== null) {
            $this->ShowSql = $param["ShowSql"];
        }

        if (array_key_exists("OwnerName",$param) and $param["OwnerName"] !== null) {
            $this->OwnerName = $param["OwnerName"];
        }

        if (array_key_exists("Avatar",$param) and $param["Avatar"] !== null) {
            $this->Avatar = $param["Avatar"];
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

        if (array_key_exists("ReportStyle",$param) and $param["ReportStyle"] !== null) {
            $this->ReportStyle = $param["ReportStyle"];
        }
    }
}
