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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 对于ScopeType为ALL/MAG时的时间窗
 *
 * @method boolean getEnabled() 获取<p>是否启用时间窗；false 表示不限制时间。</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>是否启用时间窗；false 表示不限制时间。</p>
 * @method array getRules() 获取<p>同一挂载点内的时间窗规则，满足任一规则即有效，最多 3 条。</p>
 * @method void setRules(array $Rules) 设置<p>同一挂载点内的时间窗规则，满足任一规则即有效，最多 3 条。</p>
 */
class AIGWTimeWindowConfig extends AbstractModel
{
    /**
     * @var boolean <p>是否启用时间窗；false 表示不限制时间。</p>
     */
    public $Enabled;

    /**
     * @var array <p>同一挂载点内的时间窗规则，满足任一规则即有效，最多 3 条。</p>
     */
    public $Rules;

    /**
     * @param boolean $Enabled <p>是否启用时间窗；false 表示不限制时间。</p>
     * @param array $Rules <p>同一挂载点内的时间窗规则，满足任一规则即有效，最多 3 条。</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new AIGWTimeWindowRule();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }
    }
}
