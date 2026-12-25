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
 * 同[InstanceConcurrencyConfig](https://document.capi.woa.com/document/product/583/17244#InstanceConcurrencyConfig)
 *
 * @method string getDynamicEnabled() 获取<p>是否开启智能动态并发</p>
 * @method void setDynamicEnabled(string $DynamicEnabled) 设置<p>是否开启智能动态并发</p>
 * @method integer getMaxConcurrency() 获取<p>单实例并发数最大值</p>
 * @method void setMaxConcurrency(integer $MaxConcurrency) 设置<p>单实例并发数最大值</p>
 * @method string getInstanceIsolationEnabled() 获取<p>安全隔离开关</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceIsolationEnabled(string $InstanceIsolationEnabled) 设置<p>安全隔离开关</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getType() 获取<p>基于会话：Session-Based ， 或者基于请求：Request-Based，二选一</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(string $Type) 设置<p>基于会话：Session-Based ， 或者基于请求：Request-Based，二选一</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getMixNodeConfig() 获取<p>动态并发参数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMixNodeConfig(array $MixNodeConfig) 设置<p>动态并发参数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method SessionConfig getSessionConfig() 获取<p>会话配置参数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSessionConfig(SessionConfig $SessionConfig) 设置<p>会话配置参数</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class InstanceConcurrencyConfig extends AbstractModel
{
    /**
     * @var string <p>是否开启智能动态并发</p>
     */
    public $DynamicEnabled;

    /**
     * @var integer <p>单实例并发数最大值</p>
     */
    public $MaxConcurrency;

    /**
     * @var string <p>安全隔离开关</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceIsolationEnabled;

    /**
     * @var string <p>基于会话：Session-Based ， 或者基于请求：Request-Based，二选一</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @var array <p>动态并发参数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MixNodeConfig;

    /**
     * @var SessionConfig <p>会话配置参数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SessionConfig;

    /**
     * @param string $DynamicEnabled <p>是否开启智能动态并发</p>
     * @param integer $MaxConcurrency <p>单实例并发数最大值</p>
     * @param string $InstanceIsolationEnabled <p>安全隔离开关</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Type <p>基于会话：Session-Based ， 或者基于请求：Request-Based，二选一</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $MixNodeConfig <p>动态并发参数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param SessionConfig $SessionConfig <p>会话配置参数</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("DynamicEnabled",$param) and $param["DynamicEnabled"] !== null) {
            $this->DynamicEnabled = $param["DynamicEnabled"];
        }

        if (array_key_exists("MaxConcurrency",$param) and $param["MaxConcurrency"] !== null) {
            $this->MaxConcurrency = $param["MaxConcurrency"];
        }

        if (array_key_exists("InstanceIsolationEnabled",$param) and $param["InstanceIsolationEnabled"] !== null) {
            $this->InstanceIsolationEnabled = $param["InstanceIsolationEnabled"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("MixNodeConfig",$param) and $param["MixNodeConfig"] !== null) {
            $this->MixNodeConfig = [];
            foreach ($param["MixNodeConfig"] as $key => $value){
                $obj = new MixNodeConfig();
                $obj->deserialize($value);
                array_push($this->MixNodeConfig, $obj);
            }
        }

        if (array_key_exists("SessionConfig",$param) and $param["SessionConfig"] !== null) {
            $this->SessionConfig = new SessionConfig();
            $this->SessionConfig->deserialize($param["SessionConfig"]);
        }
    }
}
