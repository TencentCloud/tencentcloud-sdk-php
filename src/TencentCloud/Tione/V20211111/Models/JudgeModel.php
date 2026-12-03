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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 裁判模型配置
 *
 * @method string getName() 获取裁判模型名
 * @method void setName(string $Name) 设置裁判模型名
 * @method string getSource() 获取裁判模型API来源：
MS：在线服务
URL：第三方URL
 * @method void setSource(string $Source) 设置裁判模型API来源：
MS：在线服务
URL：第三方URL
 * @method ModelServiceAPIInfo getModelServiceAPIInfo() 获取在线服务调用信息
 * @method void setModelServiceAPIInfo(ModelServiceAPIInfo $ModelServiceAPIInfo) 设置在线服务调用信息
 * @method ThirdPartyAPIInfo getThirdPartyAPIInfo() 获取第三方URL调用信息
 * @method void setThirdPartyAPIInfo(ThirdPartyAPIInfo $ThirdPartyAPIInfo) 设置第三方URL调用信息
 * @method string getGenerationParams() 获取裁判模型的调用参数，JSON
 * @method void setGenerationParams(string $GenerationParams) 设置裁判模型的调用参数，JSON
 * @method string getJudgeTemplateContent() 获取裁判模型打分模板内容
 * @method void setJudgeTemplateContent(string $JudgeTemplateContent) 设置裁判模型打分模板内容
 * @method string getSystemPrompt() 获取调用裁判员模型的SystemPrompt
 * @method void setSystemPrompt(string $SystemPrompt) 设置调用裁判员模型的SystemPrompt
 * @method string getTemplateId() 获取如果用户从页面创建，本字段记录了打分模板是从哪个内置/自定义打分模板创建的
 * @method void setTemplateId(string $TemplateId) 设置如果用户从页面创建，本字段记录了打分模板是从哪个内置/自定义打分模板创建的
 */
class JudgeModel extends AbstractModel
{
    /**
     * @var string 裁判模型名
     */
    public $Name;

    /**
     * @var string 裁判模型API来源：
MS：在线服务
URL：第三方URL
     */
    public $Source;

    /**
     * @var ModelServiceAPIInfo 在线服务调用信息
     */
    public $ModelServiceAPIInfo;

    /**
     * @var ThirdPartyAPIInfo 第三方URL调用信息
     */
    public $ThirdPartyAPIInfo;

    /**
     * @var string 裁判模型的调用参数，JSON
     */
    public $GenerationParams;

    /**
     * @var string 裁判模型打分模板内容
     */
    public $JudgeTemplateContent;

    /**
     * @var string 调用裁判员模型的SystemPrompt
     */
    public $SystemPrompt;

    /**
     * @var string 如果用户从页面创建，本字段记录了打分模板是从哪个内置/自定义打分模板创建的
     */
    public $TemplateId;

    /**
     * @param string $Name 裁判模型名
     * @param string $Source 裁判模型API来源：
MS：在线服务
URL：第三方URL
     * @param ModelServiceAPIInfo $ModelServiceAPIInfo 在线服务调用信息
     * @param ThirdPartyAPIInfo $ThirdPartyAPIInfo 第三方URL调用信息
     * @param string $GenerationParams 裁判模型的调用参数，JSON
     * @param string $JudgeTemplateContent 裁判模型打分模板内容
     * @param string $SystemPrompt 调用裁判员模型的SystemPrompt
     * @param string $TemplateId 如果用户从页面创建，本字段记录了打分模板是从哪个内置/自定义打分模板创建的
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("ModelServiceAPIInfo",$param) and $param["ModelServiceAPIInfo"] !== null) {
            $this->ModelServiceAPIInfo = new ModelServiceAPIInfo();
            $this->ModelServiceAPIInfo->deserialize($param["ModelServiceAPIInfo"]);
        }

        if (array_key_exists("ThirdPartyAPIInfo",$param) and $param["ThirdPartyAPIInfo"] !== null) {
            $this->ThirdPartyAPIInfo = new ThirdPartyAPIInfo();
            $this->ThirdPartyAPIInfo->deserialize($param["ThirdPartyAPIInfo"]);
        }

        if (array_key_exists("GenerationParams",$param) and $param["GenerationParams"] !== null) {
            $this->GenerationParams = $param["GenerationParams"];
        }

        if (array_key_exists("JudgeTemplateContent",$param) and $param["JudgeTemplateContent"] !== null) {
            $this->JudgeTemplateContent = $param["JudgeTemplateContent"];
        }

        if (array_key_exists("SystemPrompt",$param) and $param["SystemPrompt"] !== null) {
            $this->SystemPrompt = $param["SystemPrompt"];
        }

        if (array_key_exists("TemplateId",$param) and $param["TemplateId"] !== null) {
            $this->TemplateId = $param["TemplateId"];
        }
    }
}
