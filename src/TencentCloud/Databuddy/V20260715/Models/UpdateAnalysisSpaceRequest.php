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
 * UpdateAnalysisSpace请求参数结构体
 *
 * @method string getAnalysisSpaceId() 获取<p>分析空间唯一标识。可通过 CreateAnalysisSpace 的返回值、ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) 设置<p>分析空间唯一标识。可通过 CreateAnalysisSpace 的返回值、ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
 * @method string getWorkspaceId() 获取<p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
 * @method array getExampleQuestions() 获取<p>示例问题列表（必填，采用全量覆盖语义）。调用方必须完整回传当前列表；传空数组 [] 表示清空。最多 20 条，单条长度不超过 500 字符。</p>
 * @method void setExampleQuestions(array $ExampleQuestions) 设置<p>示例问题列表（必填，采用全量覆盖语义）。调用方必须完整回传当前列表；传空数组 [] 表示清空。最多 20 条，单条长度不超过 500 字符。</p>
 * @method string getName() 获取<p>分析空间名称（可选；传入则更新；1.UTF-8 不超过255字节（大约85个汉字。2.不含/或\。3.ASCII 控制字符范围（0-31和 127）。4.去掉首尾空格后不能是.或..））</p>
 * @method void setName(string $Name) 设置<p>分析空间名称（可选；传入则更新；1.UTF-8 不超过255字节（大约85个汉字。2.不含/或\。3.ASCII 控制字符范围（0-31和 127）。4.去掉首尾空格后不能是.或..））</p>
 * @method string getDescription() 获取<p>分析空间描述（可选；传入则更新）</p>
 * @method void setDescription(string $Description) 设置<p>分析空间描述（可选；传入则更新）</p>
 * @method string getComputeResourceId() 获取<p>分析空间计算资源id（通过listComputeResources接口获取）</p>
 * @method void setComputeResourceId(string $ComputeResourceId) 设置<p>分析空间计算资源id（通过listComputeResources接口获取）</p>
 * @method string getClusterType() 获取<p>计算资源类型标签（SPARK/DORIS）（通过listComputeResources接口获取）</p>
 * @method void setClusterType(string $ClusterType) 设置<p>计算资源类型标签（SPARK/DORIS）（通过listComputeResources接口获取）</p>
 * @method string getHomepageImage() 获取<p>嵌出页首页图片 URL（可选；华莱士嵌出界面优化需求）。proto3 optional PATCH 三态：未传→不修改（保留原值）；显式传空串→清空首页图片（回到未上传态）；显式传非空→更新首页图片 URL。</p>
 * @method void setHomepageImage(string $HomepageImage) 设置<p>嵌出页首页图片 URL（可选；华莱士嵌出界面优化需求）。proto3 optional PATCH 三态：未传→不修改（保留原值）；显式传空串→清空首页图片（回到未上传态）；显式传非空→更新首页图片 URL。</p>
 * @method string getWelcomeMessage() 获取<p>嵌出页首页欢迎语（可选；华莱士嵌出界面优化需求）。proto3 optional PATCH 三态（语义同 HomepageImage）；建议 ≤ 30 字。</p>
 * @method void setWelcomeMessage(string $WelcomeMessage) 设置<p>嵌出页首页欢迎语（可选；华莱士嵌出界面优化需求）。proto3 optional PATCH 三态（语义同 HomepageImage）；建议 ≤ 30 字。</p>
 * @method integer getShowSql() 获取<p>是否展示sql（0-不展示，1-展示），默认1</p>
 * @method void setShowSql(integer $ShowSql) 设置<p>是否展示sql（0-不展示，1-展示），默认1</p>
 * @method string getAvatar() 获取<p>用户头像（只接受cos白名单cos.wedata3.hos以及随机头像CDN：cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png）</p>
 * @method void setAvatar(string $Avatar) 设置<p>用户头像（只接受cos白名单cos.wedata3.hos以及随机头像CDN：cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png）</p>
 * @method string getReportStyle() 获取<p>分析报告偏好（可选）：TRACEABLE=分析溯源，PRESENTATION=汇报与分享；未传表示不修改。</p>
 * @method void setReportStyle(string $ReportStyle) 设置<p>分析报告偏好（可选）：TRACEABLE=分析溯源，PRESENTATION=汇报与分享；未传表示不修改。</p>
 * @method AnalysisAgentModelPolicyPatch getModelPolicyPatch() 获取<p>未传不修改模型策略。提交时须携带版本及至少一项变更。</p>
 * @method void setModelPolicyPatch(AnalysisAgentModelPolicyPatch $ModelPolicyPatch) 设置<p>未传不修改模型策略。提交时须携带版本及至少一项变更。</p>
 */
class UpdateAnalysisSpaceRequest extends AbstractModel
{
    /**
     * @var string <p>分析空间唯一标识。可通过 CreateAnalysisSpace 的返回值、ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>示例问题列表（必填，采用全量覆盖语义）。调用方必须完整回传当前列表；传空数组 [] 表示清空。最多 20 条，单条长度不超过 500 字符。</p>
     */
    public $ExampleQuestions;

    /**
     * @var string <p>分析空间名称（可选；传入则更新；1.UTF-8 不超过255字节（大约85个汉字。2.不含/或\。3.ASCII 控制字符范围（0-31和 127）。4.去掉首尾空格后不能是.或..））</p>
     */
    public $Name;

    /**
     * @var string <p>分析空间描述（可选；传入则更新）</p>
     */
    public $Description;

    /**
     * @var string <p>分析空间计算资源id（通过listComputeResources接口获取）</p>
     */
    public $ComputeResourceId;

    /**
     * @var string <p>计算资源类型标签（SPARK/DORIS）（通过listComputeResources接口获取）</p>
     */
    public $ClusterType;

    /**
     * @var string <p>嵌出页首页图片 URL（可选；华莱士嵌出界面优化需求）。proto3 optional PATCH 三态：未传→不修改（保留原值）；显式传空串→清空首页图片（回到未上传态）；显式传非空→更新首页图片 URL。</p>
     */
    public $HomepageImage;

    /**
     * @var string <p>嵌出页首页欢迎语（可选；华莱士嵌出界面优化需求）。proto3 optional PATCH 三态（语义同 HomepageImage）；建议 ≤ 30 字。</p>
     */
    public $WelcomeMessage;

    /**
     * @var integer <p>是否展示sql（0-不展示，1-展示），默认1</p>
     */
    public $ShowSql;

    /**
     * @var string <p>用户头像（只接受cos白名单cos.wedata3.hos以及随机头像CDN：cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png）</p>
     */
    public $Avatar;

    /**
     * @var string <p>分析报告偏好（可选）：TRACEABLE=分析溯源，PRESENTATION=汇报与分享；未传表示不修改。</p>
     */
    public $ReportStyle;

    /**
     * @var AnalysisAgentModelPolicyPatch <p>未传不修改模型策略。提交时须携带版本及至少一项变更。</p>
     */
    public $ModelPolicyPatch;

    /**
     * @param string $AnalysisSpaceId <p>分析空间唯一标识。可通过 CreateAnalysisSpace 的返回值、ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
     * @param string $WorkspaceId <p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
     * @param array $ExampleQuestions <p>示例问题列表（必填，采用全量覆盖语义）。调用方必须完整回传当前列表；传空数组 [] 表示清空。最多 20 条，单条长度不超过 500 字符。</p>
     * @param string $Name <p>分析空间名称（可选；传入则更新；1.UTF-8 不超过255字节（大约85个汉字。2.不含/或\。3.ASCII 控制字符范围（0-31和 127）。4.去掉首尾空格后不能是.或..））</p>
     * @param string $Description <p>分析空间描述（可选；传入则更新）</p>
     * @param string $ComputeResourceId <p>分析空间计算资源id（通过listComputeResources接口获取）</p>
     * @param string $ClusterType <p>计算资源类型标签（SPARK/DORIS）（通过listComputeResources接口获取）</p>
     * @param string $HomepageImage <p>嵌出页首页图片 URL（可选；华莱士嵌出界面优化需求）。proto3 optional PATCH 三态：未传→不修改（保留原值）；显式传空串→清空首页图片（回到未上传态）；显式传非空→更新首页图片 URL。</p>
     * @param string $WelcomeMessage <p>嵌出页首页欢迎语（可选；华莱士嵌出界面优化需求）。proto3 optional PATCH 三态（语义同 HomepageImage）；建议 ≤ 30 字。</p>
     * @param integer $ShowSql <p>是否展示sql（0-不展示，1-展示），默认1</p>
     * @param string $Avatar <p>用户头像（只接受cos白名单cos.wedata3.hos以及随机头像CDN：cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png）</p>
     * @param string $ReportStyle <p>分析报告偏好（可选）：TRACEABLE=分析溯源，PRESENTATION=汇报与分享；未传表示不修改。</p>
     * @param AnalysisAgentModelPolicyPatch $ModelPolicyPatch <p>未传不修改模型策略。提交时须携带版本及至少一项变更。</p>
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

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("ExampleQuestions",$param) and $param["ExampleQuestions"] !== null) {
            $this->ExampleQuestions = $param["ExampleQuestions"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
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

        if (array_key_exists("Avatar",$param) and $param["Avatar"] !== null) {
            $this->Avatar = $param["Avatar"];
        }

        if (array_key_exists("ReportStyle",$param) and $param["ReportStyle"] !== null) {
            $this->ReportStyle = $param["ReportStyle"];
        }

        if (array_key_exists("ModelPolicyPatch",$param) and $param["ModelPolicyPatch"] !== null) {
            $this->ModelPolicyPatch = new AnalysisAgentModelPolicyPatch();
            $this->ModelPolicyPatch->deserialize($param["ModelPolicyPatch"]);
        }
    }
}
