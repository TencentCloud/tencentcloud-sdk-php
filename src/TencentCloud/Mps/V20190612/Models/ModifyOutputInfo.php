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
 * 修改Output配置。
 *
 * @method string getOutputId() 获取<p>需要修改的Output的Id。</p>
 * @method void setOutputId(string $OutputId) 设置<p>需要修改的Output的Id。</p>
 * @method string getOutputName() 获取<p>输出的名称。</p>
 * @method void setOutputName(string $OutputName) 设置<p>输出的名称。</p>
 * @method string getDescription() 获取<p>输出的描述。</p>
 * @method void setDescription(string $Description) 设置<p>输出的描述。</p>
 * @method string getProtocol() 获取<p>输出的转推协议，支持SRT|RTP|RTMP|RTMP_PULL|RTSP_PULL|RIST。</p>
 * @method void setProtocol(string $Protocol) 设置<p>输出的转推协议，支持SRT|RTP|RTMP|RTMP_PULL|RTSP_PULL|RIST。</p>
 * @method string getOutputKind() 获取<p>输出模块类型，包括Pinpoint（单点输出，最多支持四路并发输出）；MultiMesh（多路输出，支持大于四路的并发输出，目前可以达到200路）。默认类型为 Pinpoint 输出。对于单个 Flow 一个区域最多只能有一个 MultiMesh 输出。</p>
 * @method void setOutputKind(string $OutputKind) 设置<p>输出模块类型，包括Pinpoint（单点输出，最多支持四路并发输出）；MultiMesh（多路输出，支持大于四路的并发输出，目前可以达到200路）。默认类型为 Pinpoint 输出。对于单个 Flow 一个区域最多只能有一个 MultiMesh 输出。</p>
 * @method CreateOutputSRTSettings getSRTSettings() 获取<p>转推SRT的配置。</p>
 * @method void setSRTSettings(CreateOutputSRTSettings $SRTSettings) 设置<p>转推SRT的配置。</p>
 * @method CreateOutputInfoRTPSettings getRTPSettings() 获取<p>转推RTP的配置。</p>
 * @method void setRTPSettings(CreateOutputInfoRTPSettings $RTPSettings) 设置<p>转推RTP的配置。</p>
 * @method CreateOutputRTMPSettings getRTMPSettings() 获取<p>转推RTMP的配置。</p>
 * @method void setRTMPSettings(CreateOutputRTMPSettings $RTMPSettings) 设置<p>转推RTMP的配置。</p>
 * @method array getAllowIpList() 获取<p>IP白名单列表，格式为CIDR，如0.0.0.0/0。<br>当Protocol为RTMP_PULL有效，为空代表不限制客户端IP。</p>
 * @method void setAllowIpList(array $AllowIpList) 设置<p>IP白名单列表，格式为CIDR，如0.0.0.0/0。<br>当Protocol为RTMP_PULL有效，为空代表不限制客户端IP。</p>
 * @method integer getMaxConcurrent() 获取<p>最大拉流并发数，最大4，默认4。</p>
 * @method void setMaxConcurrent(integer $MaxConcurrent) 设置<p>最大拉流并发数，最大4，默认4。</p>
 * @method array getSecurityGroupIds() 获取<p>绑定的安全组 ID。 仅支持关联一组安全组。</p>
 * @method void setSecurityGroupIds(array $SecurityGroupIds) 设置<p>绑定的安全组 ID。 仅支持关联一组安全组。</p>
 * @method array getZones() 获取<p>可用区</p>
 * @method void setZones(array $Zones) 设置<p>可用区</p>
 * @method CreateOutputRistSettings getRISTSettings() 获取<p>转推RIST的配置。</p>
 * @method void setRISTSettings(CreateOutputRistSettings $RISTSettings) 设置<p>转推RIST的配置。</p>
 * @method string getOutputType() 获取<p>输出类型：Internet/TencentCSS/StreamLive</p>
 * @method void setOutputType(string $OutputType) 设置<p>输出类型：Internet/TencentCSS/StreamLive</p>
 * @method PidSelector getPidSelector() 获取<p>对于含有多个音/视频轨的流，可以指定需要使用的轨道</p>
 * @method void setPidSelector(PidSelector $PidSelector) 设置<p>对于含有多个音/视频轨的流，可以指定需要使用的轨道</p>
 * @method StreamSelector getStreamSelector() 获取<p>对于含有多个音/视频轨的流，可以指定需要使用的轨道</p>
 * @method void setStreamSelector(StreamSelector $StreamSelector) 设置<p>对于含有多个音/视频轨的流，可以指定需要使用的轨道</p>
 * @method string getState() 获取<p>描述当前输出是禁用状态还是启用状态</p><p>枚举值：</p><ul><li>ENABLED： 启用</li><li>DISABLED： 禁用</li></ul><p>默认值：ENABLED</p>
 * @method void setState(string $State) 设置<p>描述当前输出是禁用状态还是启用状态</p><p>枚举值：</p><ul><li>ENABLED： 启用</li><li>DISABLED： 禁用</li></ul><p>默认值：ENABLED</p>
 */
class ModifyOutputInfo extends AbstractModel
{
    /**
     * @var string <p>需要修改的Output的Id。</p>
     */
    public $OutputId;

    /**
     * @var string <p>输出的名称。</p>
     */
    public $OutputName;

    /**
     * @var string <p>输出的描述。</p>
     */
    public $Description;

    /**
     * @var string <p>输出的转推协议，支持SRT|RTP|RTMP|RTMP_PULL|RTSP_PULL|RIST。</p>
     */
    public $Protocol;

    /**
     * @var string <p>输出模块类型，包括Pinpoint（单点输出，最多支持四路并发输出）；MultiMesh（多路输出，支持大于四路的并发输出，目前可以达到200路）。默认类型为 Pinpoint 输出。对于单个 Flow 一个区域最多只能有一个 MultiMesh 输出。</p>
     */
    public $OutputKind;

    /**
     * @var CreateOutputSRTSettings <p>转推SRT的配置。</p>
     */
    public $SRTSettings;

    /**
     * @var CreateOutputInfoRTPSettings <p>转推RTP的配置。</p>
     */
    public $RTPSettings;

    /**
     * @var CreateOutputRTMPSettings <p>转推RTMP的配置。</p>
     */
    public $RTMPSettings;

    /**
     * @var array <p>IP白名单列表，格式为CIDR，如0.0.0.0/0。<br>当Protocol为RTMP_PULL有效，为空代表不限制客户端IP。</p>
     */
    public $AllowIpList;

    /**
     * @var integer <p>最大拉流并发数，最大4，默认4。</p>
     */
    public $MaxConcurrent;

    /**
     * @var array <p>绑定的安全组 ID。 仅支持关联一组安全组。</p>
     */
    public $SecurityGroupIds;

    /**
     * @var array <p>可用区</p>
     */
    public $Zones;

    /**
     * @var CreateOutputRistSettings <p>转推RIST的配置。</p>
     */
    public $RISTSettings;

    /**
     * @var string <p>输出类型：Internet/TencentCSS/StreamLive</p>
     */
    public $OutputType;

    /**
     * @var PidSelector <p>对于含有多个音/视频轨的流，可以指定需要使用的轨道</p>
     * @deprecated
     */
    public $PidSelector;

    /**
     * @var StreamSelector <p>对于含有多个音/视频轨的流，可以指定需要使用的轨道</p>
     */
    public $StreamSelector;

    /**
     * @var string <p>描述当前输出是禁用状态还是启用状态</p><p>枚举值：</p><ul><li>ENABLED： 启用</li><li>DISABLED： 禁用</li></ul><p>默认值：ENABLED</p>
     */
    public $State;

    /**
     * @param string $OutputId <p>需要修改的Output的Id。</p>
     * @param string $OutputName <p>输出的名称。</p>
     * @param string $Description <p>输出的描述。</p>
     * @param string $Protocol <p>输出的转推协议，支持SRT|RTP|RTMP|RTMP_PULL|RTSP_PULL|RIST。</p>
     * @param string $OutputKind <p>输出模块类型，包括Pinpoint（单点输出，最多支持四路并发输出）；MultiMesh（多路输出，支持大于四路的并发输出，目前可以达到200路）。默认类型为 Pinpoint 输出。对于单个 Flow 一个区域最多只能有一个 MultiMesh 输出。</p>
     * @param CreateOutputSRTSettings $SRTSettings <p>转推SRT的配置。</p>
     * @param CreateOutputInfoRTPSettings $RTPSettings <p>转推RTP的配置。</p>
     * @param CreateOutputRTMPSettings $RTMPSettings <p>转推RTMP的配置。</p>
     * @param array $AllowIpList <p>IP白名单列表，格式为CIDR，如0.0.0.0/0。<br>当Protocol为RTMP_PULL有效，为空代表不限制客户端IP。</p>
     * @param integer $MaxConcurrent <p>最大拉流并发数，最大4，默认4。</p>
     * @param array $SecurityGroupIds <p>绑定的安全组 ID。 仅支持关联一组安全组。</p>
     * @param array $Zones <p>可用区</p>
     * @param CreateOutputRistSettings $RISTSettings <p>转推RIST的配置。</p>
     * @param string $OutputType <p>输出类型：Internet/TencentCSS/StreamLive</p>
     * @param PidSelector $PidSelector <p>对于含有多个音/视频轨的流，可以指定需要使用的轨道</p>
     * @param StreamSelector $StreamSelector <p>对于含有多个音/视频轨的流，可以指定需要使用的轨道</p>
     * @param string $State <p>描述当前输出是禁用状态还是启用状态</p><p>枚举值：</p><ul><li>ENABLED： 启用</li><li>DISABLED： 禁用</li></ul><p>默认值：ENABLED</p>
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
        if (array_key_exists("OutputId",$param) and $param["OutputId"] !== null) {
            $this->OutputId = $param["OutputId"];
        }

        if (array_key_exists("OutputName",$param) and $param["OutputName"] !== null) {
            $this->OutputName = $param["OutputName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("OutputKind",$param) and $param["OutputKind"] !== null) {
            $this->OutputKind = $param["OutputKind"];
        }

        if (array_key_exists("SRTSettings",$param) and $param["SRTSettings"] !== null) {
            $this->SRTSettings = new CreateOutputSRTSettings();
            $this->SRTSettings->deserialize($param["SRTSettings"]);
        }

        if (array_key_exists("RTPSettings",$param) and $param["RTPSettings"] !== null) {
            $this->RTPSettings = new CreateOutputInfoRTPSettings();
            $this->RTPSettings->deserialize($param["RTPSettings"]);
        }

        if (array_key_exists("RTMPSettings",$param) and $param["RTMPSettings"] !== null) {
            $this->RTMPSettings = new CreateOutputRTMPSettings();
            $this->RTMPSettings->deserialize($param["RTMPSettings"]);
        }

        if (array_key_exists("AllowIpList",$param) and $param["AllowIpList"] !== null) {
            $this->AllowIpList = $param["AllowIpList"];
        }

        if (array_key_exists("MaxConcurrent",$param) and $param["MaxConcurrent"] !== null) {
            $this->MaxConcurrent = $param["MaxConcurrent"];
        }

        if (array_key_exists("SecurityGroupIds",$param) and $param["SecurityGroupIds"] !== null) {
            $this->SecurityGroupIds = $param["SecurityGroupIds"];
        }

        if (array_key_exists("Zones",$param) and $param["Zones"] !== null) {
            $this->Zones = $param["Zones"];
        }

        if (array_key_exists("RISTSettings",$param) and $param["RISTSettings"] !== null) {
            $this->RISTSettings = new CreateOutputRistSettings();
            $this->RISTSettings->deserialize($param["RISTSettings"]);
        }

        if (array_key_exists("OutputType",$param) and $param["OutputType"] !== null) {
            $this->OutputType = $param["OutputType"];
        }

        if (array_key_exists("PidSelector",$param) and $param["PidSelector"] !== null) {
            $this->PidSelector = new PidSelector();
            $this->PidSelector->deserialize($param["PidSelector"]);
        }

        if (array_key_exists("StreamSelector",$param) and $param["StreamSelector"] !== null) {
            $this->StreamSelector = new StreamSelector();
            $this->StreamSelector->deserialize($param["StreamSelector"]);
        }

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }
    }
}
