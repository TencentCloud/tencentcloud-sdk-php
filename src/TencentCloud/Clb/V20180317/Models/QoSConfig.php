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
namespace TencentCloud\Clb\V20180317\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CMR实例的QoS配置。
 *
 * @method boolean getEnabled() 获取<p>是否开启QoS功能</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>是否开启QoS功能</p>
 * @method integer getDefaultPriority() 获取<p>实例级别的业务默认优先级</p><p>取值范围：[0, 2]</p><p>默认值：0</p><p>优先级数值越小，优先级越高。例如0即对应P0优先级。支持3档优先级配置。</p>
 * @method void setDefaultPriority(integer $DefaultPriority) 设置<p>实例级别的业务默认优先级</p><p>取值范围：[0, 2]</p><p>默认值：0</p><p>优先级数值越小，优先级越高。例如0即对应P0优先级。支持3档优先级配置。</p>
 * @method array getModelWatermarks() 获取<p>实例绑定生文模型的各优先级水位配置</p>
 * @method void setModelWatermarks(array $ModelWatermarks) 设置<p>实例绑定生文模型的各优先级水位配置</p>
 */
class QoSConfig extends AbstractModel
{
    /**
     * @var boolean <p>是否开启QoS功能</p>
     */
    public $Enabled;

    /**
     * @var integer <p>实例级别的业务默认优先级</p><p>取值范围：[0, 2]</p><p>默认值：0</p><p>优先级数值越小，优先级越高。例如0即对应P0优先级。支持3档优先级配置。</p>
     */
    public $DefaultPriority;

    /**
     * @var array <p>实例绑定生文模型的各优先级水位配置</p>
     */
    public $ModelWatermarks;

    /**
     * @param boolean $Enabled <p>是否开启QoS功能</p>
     * @param integer $DefaultPriority <p>实例级别的业务默认优先级</p><p>取值范围：[0, 2]</p><p>默认值：0</p><p>优先级数值越小，优先级越高。例如0即对应P0优先级。支持3档优先级配置。</p>
     * @param array $ModelWatermarks <p>实例绑定生文模型的各优先级水位配置</p>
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

        if (array_key_exists("DefaultPriority",$param) and $param["DefaultPriority"] !== null) {
            $this->DefaultPriority = $param["DefaultPriority"];
        }

        if (array_key_exists("ModelWatermarks",$param) and $param["ModelWatermarks"] !== null) {
            $this->ModelWatermarks = [];
            foreach ($param["ModelWatermarks"] as $key => $value){
                $obj = new ModelWatermarks();
                $obj->deserialize($value);
                array_push($this->ModelWatermarks, $obj);
            }
        }
    }
}
