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
 * AgentCbs 配置
 *
 * @method string getCapacity() 获取<p>AgentCBS 数据盘容量。</p><p>参数格式：无前导零的正整数加 Gi 后缀。</p><p>入参限制：容量须符合支持的容量档位；新建模板时不得超过账号在当前地域的生效上限。</p>
 * @method void setCapacity(string $Capacity) 设置<p>AgentCBS 数据盘容量。</p><p>参数格式：无前导零的正整数加 Gi 后缀。</p><p>入参限制：容量须符合支持的容量档位；新建模板时不得超过账号在当前地域的生效上限。</p>
 */
class AgentCbsSpec extends AbstractModel
{
    /**
     * @var string <p>AgentCBS 数据盘容量。</p><p>参数格式：无前导零的正整数加 Gi 后缀。</p><p>入参限制：容量须符合支持的容量档位；新建模板时不得超过账号在当前地域的生效上限。</p>
     */
    public $Capacity;

    /**
     * @param string $Capacity <p>AgentCBS 数据盘容量。</p><p>参数格式：无前导零的正整数加 Gi 后缀。</p><p>入参限制：容量须符合支持的容量档位；新建模板时不得超过账号在当前地域的生效上限。</p>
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
        if (array_key_exists("Capacity",$param) and $param["Capacity"] !== null) {
            $this->Capacity = $param["Capacity"];
        }
    }
}
