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
 * 会话参数

同[SessionConfig](https://document.capi.woa.com/document/product/583/17244#SessionConfig)
 *
 * @method string getSessionSource() 获取<p>session 来源，三选一：&#39;HEADER&#39;, &#39;COOKIE&#39;, &#39;QUERY_STRING&#39;</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSessionSource(string $SessionSource) 设置<p>session 来源，三选一：&#39;HEADER&#39;, &#39;COOKIE&#39;, &#39;QUERY_STRING&#39;</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSessionName() 获取<p>session 名称，以字母开头，非首字母可包含数字、字母、下划线、中划线，长度5-40个字符</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSessionName(string $SessionName) 设置<p>session 名称，以字母开头，非首字母可包含数字、字母、下划线、中划线，长度5-40个字符</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMaximumConcurrencySessionPerInstance() 获取<p>最大并发会话数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMaximumConcurrencySessionPerInstance(integer $MaximumConcurrencySessionPerInstance) 设置<p>最大并发会话数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMaximumTTLInSeconds() 获取<p>生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMaximumTTLInSeconds(integer $MaximumTTLInSeconds) 设置<p>生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMaximumIdleTimeInSeconds() 获取<p>空闲时长</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMaximumIdleTimeInSeconds(integer $MaximumIdleTimeInSeconds) 设置<p>空闲时长</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSessionPath() 获取<p>session 对应的路径信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSessionPath(string $SessionPath) 设置<p>session 对应的路径信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getIdleTimeoutStrategy() 获取<p>自动销毁 FATAL、自动暂停PAUSE， 只有启动安全隔离的时候才会有</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIdleTimeoutStrategy(string $IdleTimeoutStrategy) 设置<p>自动销毁 FATAL、自动暂停PAUSE， 只有启动安全隔离的时候才会有</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SessionConfig extends AbstractModel
{
    /**
     * @var string <p>session 来源，三选一：&#39;HEADER&#39;, &#39;COOKIE&#39;, &#39;QUERY_STRING&#39;</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SessionSource;

    /**
     * @var string <p>session 名称，以字母开头，非首字母可包含数字、字母、下划线、中划线，长度5-40个字符</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SessionName;

    /**
     * @var integer <p>最大并发会话数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MaximumConcurrencySessionPerInstance;

    /**
     * @var integer <p>生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MaximumTTLInSeconds;

    /**
     * @var integer <p>空闲时长</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MaximumIdleTimeInSeconds;

    /**
     * @var string <p>session 对应的路径信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SessionPath;

    /**
     * @var string <p>自动销毁 FATAL、自动暂停PAUSE， 只有启动安全隔离的时候才会有</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IdleTimeoutStrategy;

    /**
     * @param string $SessionSource <p>session 来源，三选一：&#39;HEADER&#39;, &#39;COOKIE&#39;, &#39;QUERY_STRING&#39;</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SessionName <p>session 名称，以字母开头，非首字母可包含数字、字母、下划线、中划线，长度5-40个字符</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MaximumConcurrencySessionPerInstance <p>最大并发会话数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MaximumTTLInSeconds <p>生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MaximumIdleTimeInSeconds <p>空闲时长</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SessionPath <p>session 对应的路径信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $IdleTimeoutStrategy <p>自动销毁 FATAL、自动暂停PAUSE， 只有启动安全隔离的时候才会有</p>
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
        if (array_key_exists("SessionSource",$param) and $param["SessionSource"] !== null) {
            $this->SessionSource = $param["SessionSource"];
        }

        if (array_key_exists("SessionName",$param) and $param["SessionName"] !== null) {
            $this->SessionName = $param["SessionName"];
        }

        if (array_key_exists("MaximumConcurrencySessionPerInstance",$param) and $param["MaximumConcurrencySessionPerInstance"] !== null) {
            $this->MaximumConcurrencySessionPerInstance = $param["MaximumConcurrencySessionPerInstance"];
        }

        if (array_key_exists("MaximumTTLInSeconds",$param) and $param["MaximumTTLInSeconds"] !== null) {
            $this->MaximumTTLInSeconds = $param["MaximumTTLInSeconds"];
        }

        if (array_key_exists("MaximumIdleTimeInSeconds",$param) and $param["MaximumIdleTimeInSeconds"] !== null) {
            $this->MaximumIdleTimeInSeconds = $param["MaximumIdleTimeInSeconds"];
        }

        if (array_key_exists("SessionPath",$param) and $param["SessionPath"] !== null) {
            $this->SessionPath = $param["SessionPath"];
        }

        if (array_key_exists("IdleTimeoutStrategy",$param) and $param["IdleTimeoutStrategy"] !== null) {
            $this->IdleTimeoutStrategy = $param["IdleTimeoutStrategy"];
        }
    }
}
