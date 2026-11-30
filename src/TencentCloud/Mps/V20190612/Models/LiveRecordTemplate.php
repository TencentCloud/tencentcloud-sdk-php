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
namespace TencentCloud\Mps\V20190612\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 直播录制模板详情
 *
 * @method integer getDefinition() 获取<p>录制模板唯一标识。</p>
 * @method void setDefinition(integer $Definition) 设置<p>录制模板唯一标识。</p>
 * @method HLSConfigureInfo getHLSConfigure() 获取<p>HLS 配置参数</p>
 * @method void setHLSConfigure(HLSConfigureInfo $HLSConfigure) 设置<p>HLS 配置参数</p>
 * @method MP4ConfigureInfo getMP4Configure() 获取<p>MP4配置参数</p>
 * @method void setMP4Configure(MP4ConfigureInfo $MP4Configure) 设置<p>MP4配置参数</p>
 * @method string getName() 获取<p>录制模板名称。</p>
 * @method void setName(string $Name) 设置<p>录制模板名称。</p>
 * @method string getComment() 获取<p>模板描述信息。</p>
 * @method void setComment(string $Comment) 设置<p>模板描述信息。</p>
 * @method string getType() 获取<p>模板类型，取值：</p><li>Preset：系统预置模板；</li><li>Custom：用户自定义模板。</li>
 * @method void setType(string $Type) 设置<p>模板类型，取值：</p><li>Preset：系统预置模板；</li><li>Custom：用户自定义模板。</li>
 * @method string getCreateTime() 获取<p>模板创建时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>模板创建时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
 * @method string getUpdateTime() 获取<p>模板最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>模板最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
 * @method string getRecordType() 获取<p>录制类型，取值为video（音视频录制）、audio（纯音频录制）、auto（自动探测）。</p>
 * @method void setRecordType(string $RecordType) 设置<p>录制类型，取值为video（音视频录制）、audio（纯音频录制）、auto（自动探测）。</p>
 */
class LiveRecordTemplate extends AbstractModel
{
    /**
     * @var integer <p>录制模板唯一标识。</p>
     */
    public $Definition;

    /**
     * @var HLSConfigureInfo <p>HLS 配置参数</p>
     */
    public $HLSConfigure;

    /**
     * @var MP4ConfigureInfo <p>MP4配置参数</p>
     */
    public $MP4Configure;

    /**
     * @var string <p>录制模板名称。</p>
     */
    public $Name;

    /**
     * @var string <p>模板描述信息。</p>
     */
    public $Comment;

    /**
     * @var string <p>模板类型，取值：</p><li>Preset：系统预置模板；</li><li>Custom：用户自定义模板。</li>
     */
    public $Type;

    /**
     * @var string <p>模板创建时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
     */
    public $CreateTime;

    /**
     * @var string <p>模板最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>录制类型，取值为video（音视频录制）、audio（纯音频录制）、auto（自动探测）。</p>
     */
    public $RecordType;

    /**
     * @param integer $Definition <p>录制模板唯一标识。</p>
     * @param HLSConfigureInfo $HLSConfigure <p>HLS 配置参数</p>
     * @param MP4ConfigureInfo $MP4Configure <p>MP4配置参数</p>
     * @param string $Name <p>录制模板名称。</p>
     * @param string $Comment <p>模板描述信息。</p>
     * @param string $Type <p>模板类型，取值：</p><li>Preset：系统预置模板；</li><li>Custom：用户自定义模板。</li>
     * @param string $CreateTime <p>模板创建时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
     * @param string $UpdateTime <p>模板最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
     * @param string $RecordType <p>录制类型，取值为video（音视频录制）、audio（纯音频录制）、auto（自动探测）。</p>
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
        if (array_key_exists("Definition",$param) and $param["Definition"] !== null) {
            $this->Definition = $param["Definition"];
        }

        if (array_key_exists("HLSConfigure",$param) and $param["HLSConfigure"] !== null) {
            $this->HLSConfigure = new HLSConfigureInfo();
            $this->HLSConfigure->deserialize($param["HLSConfigure"]);
        }

        if (array_key_exists("MP4Configure",$param) and $param["MP4Configure"] !== null) {
            $this->MP4Configure = new MP4ConfigureInfo();
            $this->MP4Configure->deserialize($param["MP4Configure"]);
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("RecordType",$param) and $param["RecordType"] !== null) {
            $this->RecordType = $param["RecordType"];
        }
    }
}
