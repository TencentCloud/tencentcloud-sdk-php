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
 * CreateAnalysisSpace请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
 * @method string getName() 获取<p>分析空间名称（必填；同企业同 workspace 下唯一；1.UTF-8 不超过255字节（大约85个汉字。2.不含含/或\。3.ASCII 控制字符范围（0-31和 127）。4.去掉首尾空格后不能是.或..）</p>
 * @method void setName(string $Name) 设置<p>分析空间名称（必填；同企业同 workspace 下唯一；1.UTF-8 不超过255字节（大约85个汉字。2.不含含/或\。3.ASCII 控制字符范围（0-31和 127）。4.去掉首尾空格后不能是.或..）</p>
 * @method string getDescription() 获取<p>分析空间描述（可选）</p>
 * @method void setDescription(string $Description) 设置<p>分析空间描述（可选）</p>
 * @method array getResources() 获取<p>创建时同时绑定的资源列表，可选且不超过 30 条。支持 TABLE=数据表、SEMANTIC_MODEL=指标模型、ENTITY=本体实体、LOGICAL_VIEW=逻辑视图；每项传 ResourceType 和 ResourceId。</p>
 * @method void setResources(array $Resources) 设置<p>创建时同时绑定的资源列表，可选且不超过 30 条。支持 TABLE=数据表、SEMANTIC_MODEL=指标模型、ENTITY=本体实体、LOGICAL_VIEW=逻辑视图；每项传 ResourceType 和 ResourceId。</p>
 * @method array getExampleQuestions() 获取<p>示例问题列表（可选；最多 20 条，单条长度不超过 500 字符）</p>
 * @method void setExampleQuestions(array $ExampleQuestions) 设置<p>示例问题列表（可选；最多 20 条，单条长度不超过 500 字符）</p>
 * @method integer getSpaceType() 获取<p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
 * @method void setSpaceType(integer $SpaceType) 设置<p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
 * @method string getComputeResourceId() 获取<p>TC资源选择计算资源id（通过listComputeResources接口获取）</p>
 * @method void setComputeResourceId(string $ComputeResourceId) 设置<p>TC资源选择计算资源id（通过listComputeResources接口获取）</p>
 * @method string getClusterType() 获取<p>计算资源类型标签（通过listComputeResources接口获取）</p>
 * @method void setClusterType(string $ClusterType) 设置<p>计算资源类型标签（通过listComputeResources接口获取）</p>
 * @method string getHomepageImage() 获取<p>嵌出页首页图片 URL（可选；华莱士嵌出界面优化需求）。展示位置：嵌出页首页中部品牌图区。前端上传图片后拿到 URL 再传给后端，后端仅做持久化，不校验图片内容。空串=未设置首页图片。</p>
 * @method void setHomepageImage(string $HomepageImage) 设置<p>嵌出页首页图片 URL（可选；华莱士嵌出界面优化需求）。展示位置：嵌出页首页中部品牌图区。前端上传图片后拿到 URL 再传给后端，后端仅做持久化，不校验图片内容。空串=未设置首页图片。</p>
 * @method string getWelcomeMessage() 获取<p>嵌出页首页欢迎语（可选；华莱士嵌出界面优化需求）。展示位置：嵌出页首页顶部标题下方。建议 ≤ 30 字，空串=首页不展示欢迎语。</p>
 * @method void setWelcomeMessage(string $WelcomeMessage) 设置<p>嵌出页首页欢迎语（可选；华莱士嵌出界面优化需求）。展示位置：嵌出页首页顶部标题下方。建议 ≤ 30 字，空串=首页不展示欢迎语。</p>
 * @method string getAvatar() 获取<p>用户头像（只接受cos白名单cos.wedata3.hos以及随机头像CDN：cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png）</p>
 * @method void setAvatar(string $Avatar) 设置<p>用户头像（只接受cos白名单cos.wedata3.hos以及随机头像CDN：cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png）</p>
 * @method boolean getAsyncPrepare() 获取<p>是否在后台准备数据资产（可选，默认 false）：true 时请求内只做参数校验，智能体置为 PREPARING 后立即返回，资源校验、写入和知识库同步在后台完成，前端轮询 GetAnalysisSpace 的 PrepareStatus；不传保持同步行为</p>
 * @method void setAsyncPrepare(boolean $AsyncPrepare) 设置<p>是否在后台准备数据资产（可选，默认 false）：true 时请求内只做参数校验，智能体置为 PREPARING 后立即返回，资源校验、写入和知识库同步在后台完成，前端轮询 GetAnalysisSpace 的 PrepareStatus；不传保持同步行为</p>
 * @method string getReportStyle() 获取<p>分析报告偏好：TRACEABLE=分析溯源，PRESENTATION=汇报与分享。不传时按当前租户默认规则处理。</p>
 * @method void setReportStyle(string $ReportStyle) 设置<p>分析报告偏好：TRACEABLE=分析溯源，PRESENTATION=汇报与分享。不传时按当前租户默认规则处理。</p>
 */
class CreateAnalysisSpaceRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>分析空间名称（必填；同企业同 workspace 下唯一；1.UTF-8 不超过255字节（大约85个汉字。2.不含含/或\。3.ASCII 控制字符范围（0-31和 127）。4.去掉首尾空格后不能是.或..）</p>
     */
    public $Name;

    /**
     * @var string <p>分析空间描述（可选）</p>
     */
    public $Description;

    /**
     * @var array <p>创建时同时绑定的资源列表，可选且不超过 30 条。支持 TABLE=数据表、SEMANTIC_MODEL=指标模型、ENTITY=本体实体、LOGICAL_VIEW=逻辑视图；每项传 ResourceType 和 ResourceId。</p>
     */
    public $Resources;

    /**
     * @var array <p>示例问题列表（可选；最多 20 条，单条长度不超过 500 字符）</p>
     */
    public $ExampleQuestions;

    /**
     * @var integer <p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
     */
    public $SpaceType;

    /**
     * @var string <p>TC资源选择计算资源id（通过listComputeResources接口获取）</p>
     */
    public $ComputeResourceId;

    /**
     * @var string <p>计算资源类型标签（通过listComputeResources接口获取）</p>
     */
    public $ClusterType;

    /**
     * @var string <p>嵌出页首页图片 URL（可选；华莱士嵌出界面优化需求）。展示位置：嵌出页首页中部品牌图区。前端上传图片后拿到 URL 再传给后端，后端仅做持久化，不校验图片内容。空串=未设置首页图片。</p>
     */
    public $HomepageImage;

    /**
     * @var string <p>嵌出页首页欢迎语（可选；华莱士嵌出界面优化需求）。展示位置：嵌出页首页顶部标题下方。建议 ≤ 30 字，空串=首页不展示欢迎语。</p>
     */
    public $WelcomeMessage;

    /**
     * @var string <p>用户头像（只接受cos白名单cos.wedata3.hos以及随机头像CDN：cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png）</p>
     */
    public $Avatar;

    /**
     * @var boolean <p>是否在后台准备数据资产（可选，默认 false）：true 时请求内只做参数校验，智能体置为 PREPARING 后立即返回，资源校验、写入和知识库同步在后台完成，前端轮询 GetAnalysisSpace 的 PrepareStatus；不传保持同步行为</p>
     */
    public $AsyncPrepare;

    /**
     * @var string <p>分析报告偏好：TRACEABLE=分析溯源，PRESENTATION=汇报与分享。不传时按当前租户默认规则处理。</p>
     */
    public $ReportStyle;

    /**
     * @param string $WorkspaceId <p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
     * @param string $Name <p>分析空间名称（必填；同企业同 workspace 下唯一；1.UTF-8 不超过255字节（大约85个汉字。2.不含含/或\。3.ASCII 控制字符范围（0-31和 127）。4.去掉首尾空格后不能是.或..）</p>
     * @param string $Description <p>分析空间描述（可选）</p>
     * @param array $Resources <p>创建时同时绑定的资源列表，可选且不超过 30 条。支持 TABLE=数据表、SEMANTIC_MODEL=指标模型、ENTITY=本体实体、LOGICAL_VIEW=逻辑视图；每项传 ResourceType 和 ResourceId。</p>
     * @param array $ExampleQuestions <p>示例问题列表（可选；最多 20 条，单条长度不超过 500 字符）</p>
     * @param integer $SpaceType <p>分析空间类型，枚举值：1=普通空间（默认），2=临时分析空间（DataBuddy 一次性会话等临时场景）</p>
     * @param string $ComputeResourceId <p>TC资源选择计算资源id（通过listComputeResources接口获取）</p>
     * @param string $ClusterType <p>计算资源类型标签（通过listComputeResources接口获取）</p>
     * @param string $HomepageImage <p>嵌出页首页图片 URL（可选；华莱士嵌出界面优化需求）。展示位置：嵌出页首页中部品牌图区。前端上传图片后拿到 URL 再传给后端，后端仅做持久化，不校验图片内容。空串=未设置首页图片。</p>
     * @param string $WelcomeMessage <p>嵌出页首页欢迎语（可选；华莱士嵌出界面优化需求）。展示位置：嵌出页首页顶部标题下方。建议 ≤ 30 字，空串=首页不展示欢迎语。</p>
     * @param string $Avatar <p>用户头像（只接受cos白名单cos.wedata3.hos以及随机头像CDN：cloudcache.tencent-cloud.com/qcloud/ui/static/We_Data/*.png）</p>
     * @param boolean $AsyncPrepare <p>是否在后台准备数据资产（可选，默认 false）：true 时请求内只做参数校验，智能体置为 PREPARING 后立即返回，资源校验、写入和知识库同步在后台完成，前端轮询 GetAnalysisSpace 的 PrepareStatus；不传保持同步行为</p>
     * @param string $ReportStyle <p>分析报告偏好：TRACEABLE=分析溯源，PRESENTATION=汇报与分享。不传时按当前租户默认规则处理。</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Resources",$param) and $param["Resources"] !== null) {
            $this->Resources = [];
            foreach ($param["Resources"] as $key => $value){
                $obj = new AnalysisSpaceResourceItem();
                $obj->deserialize($value);
                array_push($this->Resources, $obj);
            }
        }

        if (array_key_exists("ExampleQuestions",$param) and $param["ExampleQuestions"] !== null) {
            $this->ExampleQuestions = $param["ExampleQuestions"];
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

        if (array_key_exists("Avatar",$param) and $param["Avatar"] !== null) {
            $this->Avatar = $param["Avatar"];
        }

        if (array_key_exists("AsyncPrepare",$param) and $param["AsyncPrepare"] !== null) {
            $this->AsyncPrepare = $param["AsyncPrepare"];
        }

        if (array_key_exists("ReportStyle",$param) and $param["ReportStyle"] !== null) {
            $this->ReportStyle = $param["ReportStyle"];
        }
    }
}
