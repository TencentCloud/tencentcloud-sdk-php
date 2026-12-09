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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * waa自定义配置项
 *
 * @method string getImageId() 获取<p>自定义waa镜像ID</p>
 * @method void setImageId(string $ImageId) 设置<p>自定义waa镜像ID</p>
 * @method Resolution getResolution() 获取<p>WAA 沙箱的桌面分辨率配置，单位为像素。</p>
 * @method void setResolution(Resolution $Resolution) 设置<p>WAA 沙箱的桌面分辨率配置，单位为像素。</p>
 * @method InitScript getInitScript() 获取<p>WAA 沙箱实例的一次性初始化脚本，在实例交付前执行。</p>
 * @method void setInitScript(InitScript $InitScript) 设置<p>WAA 沙箱实例的一次性初始化脚本，在实例交付前执行。</p>
 */
class WAAConfiguration extends AbstractModel
{
    /**
     * @var string <p>自定义waa镜像ID</p>
     */
    public $ImageId;

    /**
     * @var Resolution <p>WAA 沙箱的桌面分辨率配置，单位为像素。</p>
     */
    public $Resolution;

    /**
     * @var InitScript <p>WAA 沙箱实例的一次性初始化脚本，在实例交付前执行。</p>
     */
    public $InitScript;

    /**
     * @param string $ImageId <p>自定义waa镜像ID</p>
     * @param Resolution $Resolution <p>WAA 沙箱的桌面分辨率配置，单位为像素。</p>
     * @param InitScript $InitScript <p>WAA 沙箱实例的一次性初始化脚本，在实例交付前执行。</p>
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
        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }

        if (array_key_exists("Resolution",$param) and $param["Resolution"] !== null) {
            $this->Resolution = new Resolution();
            $this->Resolution->deserialize($param["Resolution"]);
        }

        if (array_key_exists("InitScript",$param) and $param["InitScript"] !== null) {
            $this->InitScript = new InitScript();
            $this->InitScript->deserialize($param["InitScript"]);
        }
    }
}
