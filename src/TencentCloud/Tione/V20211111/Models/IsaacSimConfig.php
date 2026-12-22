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
 * 具身智能 Isaac Sim GUI 配置
 *
 * @method boolean getEnable() 获取<p>是否启用</p>
 * @method void setEnable(boolean $Enable) 设置<p>是否启用</p>
 * @method string getAccessType() 获取<p>访问方式：BROWSER（浏览器访问）/ STREAMING（串流访问）</p>
 * @method void setAccessType(string $AccessType) 设置<p>访问方式：BROWSER（浏览器访问）/ STREAMING（串流访问）</p>
 */
class IsaacSimConfig extends AbstractModel
{
    /**
     * @var boolean <p>是否启用</p>
     */
    public $Enable;

    /**
     * @var string <p>访问方式：BROWSER（浏览器访问）/ STREAMING（串流访问）</p>
     */
    public $AccessType;

    /**
     * @param boolean $Enable <p>是否启用</p>
     * @param string $AccessType <p>访问方式：BROWSER（浏览器访问）/ STREAMING（串流访问）</p>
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
        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("AccessType",$param) and $param["AccessType"] !== null) {
            $this->AccessType = $param["AccessType"];
        }
    }
}
