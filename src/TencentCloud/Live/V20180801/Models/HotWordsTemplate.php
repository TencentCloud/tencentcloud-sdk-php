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
namespace TencentCloud\Live\V20180801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 字幕热词模板。
 *
 * @method integer getTemplateId() 获取<p>模板 ID 。 CreateHotWordsTemplate 时，此参数不传。<br>ModifyHotWordsTemplate 时，此参数必传。</p>
 * @method void setTemplateId(integer $TemplateId) 设置<p>模板 ID 。 CreateHotWordsTemplate 时，此参数不传。<br>ModifyHotWordsTemplate 时，此参数必传。</p>
 * @method string getName() 获取<p>模板名称。 CreateHotWordsTemplate 必填。</p>
 * @method void setName(string $Name) 设置<p>模板名称。 CreateHotWordsTemplate 必填。</p>
 * @method string getDescription() 获取<p>描述</p>
 * @method void setDescription(string $Description) 设置<p>描述</p>
 * @method string getWordList() 获取<p>热词|权重， 逗号分隔。</p>
 * @method void setWordList(string $WordList) 设置<p>热词|权重， 逗号分隔。</p>
 * @method string getCreateTime() 获取<p>创建时间。</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间。</p>
 * @method string getUpdateTime() 获取<p>更新时间。</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间。</p>
 * @method string getType() 获取<p>词库类型. hotword:热词; term:术语词库。</p>
 * @method void setType(string $Type) 设置<p>词库类型. hotword:热词; term:术语词库。</p>
 * @method string getTermBase() 获取<p>术语库id,仅当type为term时有效。</p>
 * @method void setTermBase(string $TermBase) 设置<p>术语库id,仅当type为term时有效。</p>
 * @method string getSource() 获取<p>术语时有效，源语言。</p>
 * @method void setSource(string $Source) 设置<p>术语时有效，源语言。</p>
 * @method string getTarget() 获取<p>术语时有效，目标语言。</p>
 * @method void setTarget(string $Target) 设置<p>术语时有效，目标语言。</p>
 * @method boolean getReversible() 获取<p>术语时有效，是否双向。</p>
 * @method void setReversible(boolean $Reversible) 设置<p>术语时有效，是否双向。</p>
 * @method array getTermPhrase() 获取<p>术语时有效，术语对。</p>
 * @method void setTermPhrase(array $TermPhrase) 设置<p>术语时有效，术语对。</p>
 */
class HotWordsTemplate extends AbstractModel
{
    /**
     * @var integer <p>模板 ID 。 CreateHotWordsTemplate 时，此参数不传。<br>ModifyHotWordsTemplate 时，此参数必传。</p>
     */
    public $TemplateId;

    /**
     * @var string <p>模板名称。 CreateHotWordsTemplate 必填。</p>
     */
    public $Name;

    /**
     * @var string <p>描述</p>
     */
    public $Description;

    /**
     * @var string <p>热词|权重， 逗号分隔。</p>
     */
    public $WordList;

    /**
     * @var string <p>创建时间。</p>
     */
    public $CreateTime;

    /**
     * @var string <p>更新时间。</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>词库类型. hotword:热词; term:术语词库。</p>
     */
    public $Type;

    /**
     * @var string <p>术语库id,仅当type为term时有效。</p>
     */
    public $TermBase;

    /**
     * @var string <p>术语时有效，源语言。</p>
     */
    public $Source;

    /**
     * @var string <p>术语时有效，目标语言。</p>
     */
    public $Target;

    /**
     * @var boolean <p>术语时有效，是否双向。</p>
     */
    public $Reversible;

    /**
     * @var array <p>术语时有效，术语对。</p>
     */
    public $TermPhrase;

    /**
     * @param integer $TemplateId <p>模板 ID 。 CreateHotWordsTemplate 时，此参数不传。<br>ModifyHotWordsTemplate 时，此参数必传。</p>
     * @param string $Name <p>模板名称。 CreateHotWordsTemplate 必填。</p>
     * @param string $Description <p>描述</p>
     * @param string $WordList <p>热词|权重， 逗号分隔。</p>
     * @param string $CreateTime <p>创建时间。</p>
     * @param string $UpdateTime <p>更新时间。</p>
     * @param string $Type <p>词库类型. hotword:热词; term:术语词库。</p>
     * @param string $TermBase <p>术语库id,仅当type为term时有效。</p>
     * @param string $Source <p>术语时有效，源语言。</p>
     * @param string $Target <p>术语时有效，目标语言。</p>
     * @param boolean $Reversible <p>术语时有效，是否双向。</p>
     * @param array $TermPhrase <p>术语时有效，术语对。</p>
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
        if (array_key_exists("TemplateId",$param) and $param["TemplateId"] !== null) {
            $this->TemplateId = $param["TemplateId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("WordList",$param) and $param["WordList"] !== null) {
            $this->WordList = $param["WordList"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("TermBase",$param) and $param["TermBase"] !== null) {
            $this->TermBase = $param["TermBase"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("Target",$param) and $param["Target"] !== null) {
            $this->Target = $param["Target"];
        }

        if (array_key_exists("Reversible",$param) and $param["Reversible"] !== null) {
            $this->Reversible = $param["Reversible"];
        }

        if (array_key_exists("TermPhrase",$param) and $param["TermPhrase"] !== null) {
            $this->TermPhrase = [];
            foreach ($param["TermPhrase"] as $key => $value){
                $obj = new TermPhrase();
                $obj->deserialize($value);
                array_push($this->TermPhrase, $obj);
            }
        }
    }
}
