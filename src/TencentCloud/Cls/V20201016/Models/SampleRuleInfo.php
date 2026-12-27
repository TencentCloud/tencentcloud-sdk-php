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
namespace TencentCloud\Cls\V20201016\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 采集抽样规则
 *
 * @method string getKey() 获取<p>参与匹配的字段名。日志中不存在该字段时视为不命中，继续匹配下一条规则。</p><p>入参限制：长度小于128，且不能为空字符串</p><p>全文类日志固定填  <code>__CONTENT__</code> 。</p>
 * @method void setKey(string $Key) 设置<p>参与匹配的字段名。日志中不存在该字段时视为不命中，继续匹配下一条规则。</p><p>入参限制：长度小于128，且不能为空字符串</p><p>全文类日志固定填  <code>__CONTENT__</code> 。</p>
 * @method string getRule() 获取<p>匹配正则。</p><p>入参限制：长度小于256，不能为空字符串</p>
 * @method void setRule(string $Rule) 设置<p>匹配正则。</p><p>入参限制：长度小于256，不能为空字符串</p>
 * @method float getRate() 获取<p>命中本规则时的上报比例</p><p>取值范围：[0.01, 100]</p><p>最多两位小数</p>
 * @method void setRate(float $Rate) 设置<p>命中本规则时的上报比例</p><p>取值范围：[0.01, 100]</p><p>最多两位小数</p>
 */
class SampleRuleInfo extends AbstractModel
{
    /**
     * @var string <p>参与匹配的字段名。日志中不存在该字段时视为不命中，继续匹配下一条规则。</p><p>入参限制：长度小于128，且不能为空字符串</p><p>全文类日志固定填  <code>__CONTENT__</code> 。</p>
     */
    public $Key;

    /**
     * @var string <p>匹配正则。</p><p>入参限制：长度小于256，不能为空字符串</p>
     */
    public $Rule;

    /**
     * @var float <p>命中本规则时的上报比例</p><p>取值范围：[0.01, 100]</p><p>最多两位小数</p>
     */
    public $Rate;

    /**
     * @param string $Key <p>参与匹配的字段名。日志中不存在该字段时视为不命中，继续匹配下一条规则。</p><p>入参限制：长度小于128，且不能为空字符串</p><p>全文类日志固定填  <code>__CONTENT__</code> 。</p>
     * @param string $Rule <p>匹配正则。</p><p>入参限制：长度小于256，不能为空字符串</p>
     * @param float $Rate <p>命中本规则时的上报比例</p><p>取值范围：[0.01, 100]</p><p>最多两位小数</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Rule",$param) and $param["Rule"] !== null) {
            $this->Rule = $param["Rule"];
        }

        if (array_key_exists("Rate",$param) and $param["Rate"] !== null) {
            $this->Rate = $param["Rate"];
        }
    }
}
