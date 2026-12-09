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
 * AI网关模型可用范围
 *
 * @method string getScopeType() 获取<p>范围类型</p><p>枚举值：</p><ul><li>ALL： 允许全部访问</li><li>ALLOWLIST： 允许访问的模型列表</li><li>MAG： 模型访问组</li></ul>
 * @method void setScopeType(string $ScopeType) 设置<p>范围类型</p><p>枚举值：</p><ul><li>ALL： 允许全部访问</li><li>ALLOWLIST： 允许访问的模型列表</li><li>MAG： 模型访问组</li></ul>
 * @method array getAllowList() 获取<p>允许访问的模型列表，ScopeType=ALLOWLIST时设置</p>
 * @method void setAllowList(array $AllowList) 设置<p>允许访问的模型列表，ScopeType=ALLOWLIST时设置</p>
 * @method array getMagRefs() 获取<p>模型访问组，ScopeType=MAG时设置</p>
 * @method void setMagRefs(array $MagRefs) 设置<p>模型访问组，ScopeType=MAG时设置</p>
 * @method array getAllowedModels() 获取<p>允许访问的模型与供应商列表；设置后以该列表作为模型范围。</p>
 * @method void setAllowedModels(array $AllowedModels) 设置<p>允许访问的模型与供应商列表；设置后以该列表作为模型范围。</p>
 * @method AIGWTimeWindowConfig getTimeWindow() 获取<p>ALL 或 MAG 范围的统一时间窗，与 ModelTimeWindows 互斥。</p>
 * @method void setTimeWindow(AIGWTimeWindowConfig $TimeWindow) 设置<p>ALL 或 MAG 范围的统一时间窗，与 ModelTimeWindows 互斥。</p>
 * @method array getModelTimeWindows() 获取<p>ALLOWLIST 范围内各模型与供应商组合的时间窗。</p>
 * @method void setModelTimeWindows(array $ModelTimeWindows) 设置<p>ALLOWLIST 范围内各模型与供应商组合的时间窗。</p>
 */
class AIGWModelScope extends AbstractModel
{
    /**
     * @var string <p>范围类型</p><p>枚举值：</p><ul><li>ALL： 允许全部访问</li><li>ALLOWLIST： 允许访问的模型列表</li><li>MAG： 模型访问组</li></ul>
     */
    public $ScopeType;

    /**
     * @var array <p>允许访问的模型列表，ScopeType=ALLOWLIST时设置</p>
     */
    public $AllowList;

    /**
     * @var array <p>模型访问组，ScopeType=MAG时设置</p>
     */
    public $MagRefs;

    /**
     * @var array <p>允许访问的模型与供应商列表；设置后以该列表作为模型范围。</p>
     */
    public $AllowedModels;

    /**
     * @var AIGWTimeWindowConfig <p>ALL 或 MAG 范围的统一时间窗，与 ModelTimeWindows 互斥。</p>
     */
    public $TimeWindow;

    /**
     * @var array <p>ALLOWLIST 范围内各模型与供应商组合的时间窗。</p>
     */
    public $ModelTimeWindows;

    /**
     * @param string $ScopeType <p>范围类型</p><p>枚举值：</p><ul><li>ALL： 允许全部访问</li><li>ALLOWLIST： 允许访问的模型列表</li><li>MAG： 模型访问组</li></ul>
     * @param array $AllowList <p>允许访问的模型列表，ScopeType=ALLOWLIST时设置</p>
     * @param array $MagRefs <p>模型访问组，ScopeType=MAG时设置</p>
     * @param array $AllowedModels <p>允许访问的模型与供应商列表；设置后以该列表作为模型范围。</p>
     * @param AIGWTimeWindowConfig $TimeWindow <p>ALL 或 MAG 范围的统一时间窗，与 ModelTimeWindows 互斥。</p>
     * @param array $ModelTimeWindows <p>ALLOWLIST 范围内各模型与供应商组合的时间窗。</p>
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
        if (array_key_exists("ScopeType",$param) and $param["ScopeType"] !== null) {
            $this->ScopeType = $param["ScopeType"];
        }

        if (array_key_exists("AllowList",$param) and $param["AllowList"] !== null) {
            $this->AllowList = $param["AllowList"];
        }

        if (array_key_exists("MagRefs",$param) and $param["MagRefs"] !== null) {
            $this->MagRefs = $param["MagRefs"];
        }

        if (array_key_exists("AllowedModels",$param) and $param["AllowedModels"] !== null) {
            $this->AllowedModels = [];
            foreach ($param["AllowedModels"] as $key => $value){
                $obj = new AIGWAllowedModel();
                $obj->deserialize($value);
                array_push($this->AllowedModels, $obj);
            }
        }

        if (array_key_exists("TimeWindow",$param) and $param["TimeWindow"] !== null) {
            $this->TimeWindow = new AIGWTimeWindowConfig();
            $this->TimeWindow->deserialize($param["TimeWindow"]);
        }

        if (array_key_exists("ModelTimeWindows",$param) and $param["ModelTimeWindows"] !== null) {
            $this->ModelTimeWindows = [];
            foreach ($param["ModelTimeWindows"] as $key => $value){
                $obj = new AIGWModelTimeWindow();
                $obj->deserialize($value);
                array_push($this->ModelTimeWindows, $obj);
            }
        }
    }
}
