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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 漏洞防御 / 内存马注入放行规则内容，结构对齐 Agent 白名单 INI 段
 *
 * @method integer getFilterType() 获取<p>加白方式</p><p>枚举值：</p><ul><li>0： 恶意特征加白</li><li>1： 请求URL加白</li><li>2： IP/URL阻断（暂不支持）</li></ul>
 * @method void setFilterType(integer $FilterType) 设置<p>加白方式</p><p>枚举值：</p><ul><li>0： 恶意特征加白</li><li>1： 请求URL加白</li><li>2： IP/URL阻断（暂不支持）</li></ul>
 * @method integer getMatchMode() 获取<p>匹配模式</p><p>枚举值：</p><ul><li>0： 完全匹配</li><li>1： 前缀匹配</li><li>2： 后缀匹配</li><li>4： 任意匹配</li><li>5： 部分匹配</li><li>6： 正则匹配</li></ul>
 * @method void setMatchMode(integer $MatchMode) 设置<p>匹配模式</p><p>枚举值：</p><ul><li>0： 完全匹配</li><li>1： 前缀匹配</li><li>2： 后缀匹配</li><li>4： 任意匹配</li><li>5： 部分匹配</li><li>6： 正则匹配</li></ul>
 * @method string getContent() 获取<p>匹配内容</p>
 * @method void setContent(string $Content) 设置<p>匹配内容</p>
 * @method string getAttackType() 获取<p>攻击类型id</p>
 * @method void setAttackType(string $AttackType) 设置<p>攻击类型id</p>
 * @method string getIP() 获取<p>来源 IP，IP/IP段，支持ipv4，多个用英文;隔开</p>
 * @method void setIP(string $IP) 设置<p>来源 IP，IP/IP段，支持ipv4，多个用英文;隔开</p>
 */
class RuleContentRaspAllow extends AbstractModel
{
    /**
     * @var integer <p>加白方式</p><p>枚举值：</p><ul><li>0： 恶意特征加白</li><li>1： 请求URL加白</li><li>2： IP/URL阻断（暂不支持）</li></ul>
     */
    public $FilterType;

    /**
     * @var integer <p>匹配模式</p><p>枚举值：</p><ul><li>0： 完全匹配</li><li>1： 前缀匹配</li><li>2： 后缀匹配</li><li>4： 任意匹配</li><li>5： 部分匹配</li><li>6： 正则匹配</li></ul>
     */
    public $MatchMode;

    /**
     * @var string <p>匹配内容</p>
     */
    public $Content;

    /**
     * @var string <p>攻击类型id</p>
     */
    public $AttackType;

    /**
     * @var string <p>来源 IP，IP/IP段，支持ipv4，多个用英文;隔开</p>
     */
    public $IP;

    /**
     * @param integer $FilterType <p>加白方式</p><p>枚举值：</p><ul><li>0： 恶意特征加白</li><li>1： 请求URL加白</li><li>2： IP/URL阻断（暂不支持）</li></ul>
     * @param integer $MatchMode <p>匹配模式</p><p>枚举值：</p><ul><li>0： 完全匹配</li><li>1： 前缀匹配</li><li>2： 后缀匹配</li><li>4： 任意匹配</li><li>5： 部分匹配</li><li>6： 正则匹配</li></ul>
     * @param string $Content <p>匹配内容</p>
     * @param string $AttackType <p>攻击类型id</p>
     * @param string $IP <p>来源 IP，IP/IP段，支持ipv4，多个用英文;隔开</p>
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
        if (array_key_exists("FilterType",$param) and $param["FilterType"] !== null) {
            $this->FilterType = $param["FilterType"];
        }

        if (array_key_exists("MatchMode",$param) and $param["MatchMode"] !== null) {
            $this->MatchMode = $param["MatchMode"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("AttackType",$param) and $param["AttackType"] !== null) {
            $this->AttackType = $param["AttackType"];
        }

        if (array_key_exists("IP",$param) and $param["IP"] !== null) {
            $this->IP = $param["IP"];
        }
    }
}
