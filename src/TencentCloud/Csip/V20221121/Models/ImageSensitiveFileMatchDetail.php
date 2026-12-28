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
 * 镜像敏感文件信息命中详情
 *
 * @method integer getStartLine() 获取<p>风险起始所在行号</p>
 * @method void setStartLine(integer $StartLine) 设置<p>风险起始所在行号</p>
 * @method integer getEndLine() 获取<p>风险结束所在行号</p>
 * @method void setEndLine(integer $EndLine) 设置<p>风险结束所在行号</p>
 * @method string getMatchData() 获取<p>脱敏后的风险信息</p>
 * @method void setMatchData(string $MatchData) 设置<p>脱敏后的风险信息</p>
 * @method string getRuleId() 获取<p>命中规则id</p>
 * @method void setRuleId(string $RuleId) 设置<p>命中规则id</p>
 * @method string getRuleName() 获取<p>命中规则名</p>
 * @method void setRuleName(string $RuleName) 设置<p>命中规则名</p>
 * @method string getCategory() 获取<p>命中规则分类</p>
 * @method void setCategory(string $Category) 设置<p>命中规则分类</p>
 * @method string getDescription() 获取<p>规则描述信息</p>
 * @method void setDescription(string $Description) 设置<p>规则描述信息</p>
 * @method string getFixSuggestion() 获取<p>风险修复建议</p>
 * @method void setFixSuggestion(string $FixSuggestion) 设置<p>风险修复建议</p>
 * @method string getLevel() 获取<p>风险级别</p><p>枚举值：</p><ul><li>LOW： 低风险</li><li>MEDIUM： 中分线</li><li>HIGH： 高风险</li><li>CRITICAL： 严重风险</li></ul>
 * @method void setLevel(string $Level) 设置<p>风险级别</p><p>枚举值：</p><ul><li>LOW： 低风险</li><li>MEDIUM： 中分线</li><li>HIGH： 高风险</li><li>CRITICAL： 严重风险</li></ul>
 */
class ImageSensitiveFileMatchDetail extends AbstractModel
{
    /**
     * @var integer <p>风险起始所在行号</p>
     */
    public $StartLine;

    /**
     * @var integer <p>风险结束所在行号</p>
     */
    public $EndLine;

    /**
     * @var string <p>脱敏后的风险信息</p>
     */
    public $MatchData;

    /**
     * @var string <p>命中规则id</p>
     */
    public $RuleId;

    /**
     * @var string <p>命中规则名</p>
     */
    public $RuleName;

    /**
     * @var string <p>命中规则分类</p>
     */
    public $Category;

    /**
     * @var string <p>规则描述信息</p>
     */
    public $Description;

    /**
     * @var string <p>风险修复建议</p>
     */
    public $FixSuggestion;

    /**
     * @var string <p>风险级别</p><p>枚举值：</p><ul><li>LOW： 低风险</li><li>MEDIUM： 中分线</li><li>HIGH： 高风险</li><li>CRITICAL： 严重风险</li></ul>
     */
    public $Level;

    /**
     * @param integer $StartLine <p>风险起始所在行号</p>
     * @param integer $EndLine <p>风险结束所在行号</p>
     * @param string $MatchData <p>脱敏后的风险信息</p>
     * @param string $RuleId <p>命中规则id</p>
     * @param string $RuleName <p>命中规则名</p>
     * @param string $Category <p>命中规则分类</p>
     * @param string $Description <p>规则描述信息</p>
     * @param string $FixSuggestion <p>风险修复建议</p>
     * @param string $Level <p>风险级别</p><p>枚举值：</p><ul><li>LOW： 低风险</li><li>MEDIUM： 中分线</li><li>HIGH： 高风险</li><li>CRITICAL： 严重风险</li></ul>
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
        if (array_key_exists("StartLine",$param) and $param["StartLine"] !== null) {
            $this->StartLine = $param["StartLine"];
        }

        if (array_key_exists("EndLine",$param) and $param["EndLine"] !== null) {
            $this->EndLine = $param["EndLine"];
        }

        if (array_key_exists("MatchData",$param) and $param["MatchData"] !== null) {
            $this->MatchData = $param["MatchData"];
        }

        if (array_key_exists("RuleId",$param) and $param["RuleId"] !== null) {
            $this->RuleId = $param["RuleId"];
        }

        if (array_key_exists("RuleName",$param) and $param["RuleName"] !== null) {
            $this->RuleName = $param["RuleName"];
        }

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("FixSuggestion",$param) and $param["FixSuggestion"] !== null) {
            $this->FixSuggestion = $param["FixSuggestion"];
        }

        if (array_key_exists("Level",$param) and $param["Level"] !== null) {
            $this->Level = $param["Level"];
        }
    }
}
