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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyAuthEmailTemplate请求参数结构体
 *
 * @method string getEnvId() 获取<p>环境id</p>
 * @method void setEnvId(string $EnvId) 设置<p>环境id</p>
 * @method string getTemplate() 获取<p>模板枚举：invite/confirmation/recovery/email_change/magic_link/reauthentication。最大 256 字符。</p>
 * @method void setTemplate(string $Template) 设置<p>模板枚举：invite/confirmation/recovery/email_change/magic_link/reauthentication。最大 256 字符。</p>
 */
class ModifyAuthEmailTemplateRequest extends AbstractModel
{
    /**
     * @var string <p>环境id</p>
     */
    public $EnvId;

    /**
     * @var string <p>模板枚举：invite/confirmation/recovery/email_change/magic_link/reauthentication。最大 256 字符。</p>
     */
    public $Template;

    /**
     * @param string $EnvId <p>环境id</p>
     * @param string $Template <p>模板枚举：invite/confirmation/recovery/email_change/magic_link/reauthentication。最大 256 字符。</p>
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
        if (array_key_exists("EnvId",$param) and $param["EnvId"] !== null) {
            $this->EnvId = $param["EnvId"];
        }

        if (array_key_exists("Template",$param) and $param["Template"] !== null) {
            $this->Template = $param["Template"];
        }
    }
}
