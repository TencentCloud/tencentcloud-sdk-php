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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyAclTemplate请求参数结构体
 *
 * @method string getTemplateId() 获取<p>模板Id</p>
 * @method void setTemplateId(string $TemplateId) 设置<p>模板Id</p>
 * @method string getTemplateName() 获取<p>模板名称</p>
 * @method void setTemplateName(string $TemplateName) 设置<p>模板名称</p>
 * @method string getTemplateDesc() 获取<p>模板描述</p>
 * @method void setTemplateDesc(string $TemplateDesc) 设置<p>模板描述</p>
 * @method string getTemplateContent() 获取<p>模板内容</p>
 * @method void setTemplateContent(string $TemplateContent) 设置<p>模板内容</p>
 * @method string getProtocolType() 获取<p>协议类型(端口模板专用): TCP/UDP/ANY。非端口模板留空</p>
 * @method void setProtocolType(string $ProtocolType) 设置<p>协议类型(端口模板专用): TCP/UDP/ANY。非端口模板留空</p>
 */
class ModifyAclTemplateRequest extends AbstractModel
{
    /**
     * @var string <p>模板Id</p>
     */
    public $TemplateId;

    /**
     * @var string <p>模板名称</p>
     */
    public $TemplateName;

    /**
     * @var string <p>模板描述</p>
     */
    public $TemplateDesc;

    /**
     * @var string <p>模板内容</p>
     */
    public $TemplateContent;

    /**
     * @var string <p>协议类型(端口模板专用): TCP/UDP/ANY。非端口模板留空</p>
     */
    public $ProtocolType;

    /**
     * @param string $TemplateId <p>模板Id</p>
     * @param string $TemplateName <p>模板名称</p>
     * @param string $TemplateDesc <p>模板描述</p>
     * @param string $TemplateContent <p>模板内容</p>
     * @param string $ProtocolType <p>协议类型(端口模板专用): TCP/UDP/ANY。非端口模板留空</p>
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
        if (array_key_exists("TemplateId",$param) and $param["TemplateId"] !== null) {
            $this->TemplateId = $param["TemplateId"];
        }

        if (array_key_exists("TemplateName",$param) and $param["TemplateName"] !== null) {
            $this->TemplateName = $param["TemplateName"];
        }

        if (array_key_exists("TemplateDesc",$param) and $param["TemplateDesc"] !== null) {
            $this->TemplateDesc = $param["TemplateDesc"];
        }

        if (array_key_exists("TemplateContent",$param) and $param["TemplateContent"] !== null) {
            $this->TemplateContent = $param["TemplateContent"];
        }

        if (array_key_exists("ProtocolType",$param) and $param["ProtocolType"] !== null) {
            $this->ProtocolType = $param["ProtocolType"];
        }
    }
}
